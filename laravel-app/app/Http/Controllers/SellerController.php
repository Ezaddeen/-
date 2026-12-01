<?php

namespace App\Http\Controllers;

// يدير هذا المتحكم مساحة البائع والمنتجات والمخزون والطلبات والتقارير والملف الشخصي.

use App\Models\Order;
use App\Models\Product;
use App\Models\SellerApplication;
use App\Support\DemoCatalog;
use App\Support\SanaaLocations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SellerController extends Controller
{
    private const ORDER_STATUSES = [
        'بانتظار قبول البائع',
        'قيد التجهيز',
        'جاهز للاستلام من المندوب',
        'تم الشحن',
        'تم التسليم',
    ];

    // يحتوي كتالوج العرض على التصنيفات والبيانات المرجعية المستخدمة في نماذج البائع.
    public function __construct(private readonly DemoCatalog $catalog) {}

    // يعرض مؤشرات الطلبات والمبيعات والمنتجات المنخفضة المخزون للبائع.
    public function dashboard(Request $request): View
    {
        $products = $this->sellerProducts($request);
        $orders = $this->sellerOrders($request);
        $lowStockProducts = array_values(array_filter($products, fn (array $product): bool => $product['stock'] <= 3));

        return view('seller.dashboard', [
            'profile' => $this->sellerProfile($request),
            'products' => $products,
            'orders' => $orders,
            'sales' => array_sum(array_map(fn (array $order): int => $order['status'] === 'تم التسليم' ? $order['total'] : 0, $orders)),
            'lowStockProducts' => $lowStockProducts,
            'orderStatusCounts' => array_count_values(array_column($orders, 'status')),
            'dailySales' => $this->dailySales($orders),
        ]);
    }

    // يعرض حالات مخزون منتجات البائع مع تنبيهات الكمية المنخفضة.
    public function inventory(Request $request): View
    {
        $products = $this->sellerProducts($request);

        return view('seller.inventory', [
            'products' => $products,
            'lowStockProducts' => array_values(array_filter($products, fn (array $product): bool => $product['stock'] <= 3)),
            'totalStock' => array_sum(array_column($products, 'stock')),
        ]);
    }

    // يعرض تقرير المبيعات والمنتجات والطلبات ضمن فترة التاريخ المختارة.
    public function reports(Request $request): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $orders = $this->sellerOrders($request);
        $orders = array_filter($orders, function (array $order) use ($filters): bool {
            $date = substr($order['created_at'] ?? '', 0, 10);

            return $date !== ''
                && (! isset($filters['from']) || $date >= $filters['from'])
                && (! isset($filters['to']) || $date <= $filters['to']);
        });
        $completedOrders = array_filter($orders, fn (array $order): bool => $order['status'] === 'تم التسليم');
        $bestProducts = [];

        foreach ($completedOrders as $order) {
            foreach ($order['items'] as $item) {
                $slug = $item['slug'];
                $bestProducts[$slug] ??= ['name' => $item['name'], 'quantity' => 0, 'sales' => 0];
                $bestProducts[$slug]['quantity'] += $item['quantity'];
                $bestProducts[$slug]['sales'] += $item['price'] * $item['quantity'];
            }
        }

        usort($bestProducts, fn (array $left, array $right): int => $right['quantity'] <=> $left['quantity']);
        $sales = array_sum(array_map(fn (array $order): int => $order['total'], $completedOrders));

        return view('seller.reports', [
            'orders' => $orders,
            'completedOrders' => $completedOrders,
            'bestProducts' => $bestProducts,
            'sales' => $sales,
            'averageOrder' => count($completedOrders) > 0 ? (int) round($sales / count($completedOrders)) : 0,
            'filters' => $filters,
        ]);
    }

    // يعرض منتجات حساب البائع المسجل فقط.
    public function products(Request $request): View
    {
        return view('seller.products.index', ['products' => $this->sellerProducts($request)]);
    }

    // يعرض نموذج إضافة منتج جديد مع التصنيفات وبيانات المتجر.
    public function createProduct(Request $request): View
    {
        return view('seller.products.form', [
            'product' => null,
            'categories' => $this->catalog->categories(),
            'profile' => $this->sellerProfile($request),
        ]);
    }

    // يتحقق من بيانات المنتج ويحفظه مملوكًا لحساب البائع الحالي.
    public function storeProduct(Request $request): RedirectResponse
    {
        $product = $this->validateProduct($request);
        $slug = 'piece-'.Str::lower(Str::random(8));
        $store = $this->activeStore($request);
        $profile = $this->sellerProfile($request);
        $imageUrl = $product['image_url'] ?? null;
        unset($product['image_url']);
        $product['image'] = $request->hasFile('image')
            ? '/'.ltrim(Storage::disk('public')->url($request->file('image')->store('products', 'public')), '/')
            : $imageUrl;
        $request->user()->products()->create($this->normalizeProduct($product, $slug, $profile, $request->user()->id, $store));

        return redirect()->route('seller.products.index')->with('status', 'تمت إضافة المنتج إلى قائمة متجرك.');
    }

    // يعرض نموذج تعديل منتج بعد التحقق من ملكية البائع له.
    public function editProduct(Request $request, string $slug): View
    {
        $product = $this->findSellerProduct($request, $slug);
        abort_if($product === null, 404);

        return view('seller.products.form', [
            'product' => $product,
            'categories' => $this->catalog->categories(),
            'profile' => $this->sellerProfile($request),
        ]);
    }

    // يحدث منتجا موجودا بعد التحقق من صلاحيته وملكيته للبائع.
    public function updateProduct(Request $request, string $slug): RedirectResponse
    {
        $existing = $this->findSellerProduct($request, $slug);
        abort_if($existing === null, 404);

        $product = $this->validateProduct($request);
        $productRecord = $request->user()->products()->where('slug', $slug)->firstOrFail();
        $store = $this->activeStore($request);
        $imageUrl = $product['image_url'] ?? null;
        unset($product['image_url']);
        if ($request->hasFile('image')) {
            $product['image'] = '/'.ltrim(Storage::disk('public')->url($request->file('image')->store('products', 'public')), '/');
            $product['image_source_url'] = null;
            $product['image_attribution'] = null;
            $product['image_license'] = null;
            $product['image_license_url'] = null;
        } elseif ($imageUrl !== null) {
            $product['image'] = $imageUrl;
            $product['image_source_url'] = null;
            $product['image_attribution'] = null;
            $product['image_license'] = null;
            $product['image_license_url'] = null;
        } else {
            $product['image'] = $productRecord->image;
        }
        $productRecord->update($this->normalizeProduct($product, $slug, $this->sellerProfile($request), $request->user()->id, $store));

        return redirect()->route('seller.products.index')->with('status', 'تم تحديث بيانات المنتج.');
    }

    // يعرض الطلبات التي تحتوي عناصر تعود للبائع الحالي.
    public function orders(Request $request): View
    {
        return view('seller.orders.index', ['orders' => $this->sellerOrders($request)]);
    }

    // يعرض تفاصيل طلب البائع ويطبق قائمة الحالات المسموحة.
    public function orderDetails(Request $request, string $reference): View
    {
        $order = $this->sellerOrders($request)[$reference] ?? null;
        abort_if($order === null, 404);

        return view('seller.orders.show', [
            'order' => $order,
            'statuses' => self::ORDER_STATUSES,
            'nextStatus' => $this->nextStatus($order['status']),
        ]);
    }

    // ينقل حالة الطلب إلى الحالة التالية المسموحة ويخزن تاريخ التحول.
    public function updateOrderStatus(Request $request, string $reference): RedirectResponse
    {
        $order = $this->sellerOrders($request)[$reference] ?? null;
        abort_if($order === null, 404);

        $nextStatus = $this->nextStatus($order['status']);
        abort_if($nextStatus === null, 422);
        $validated = $request->validate(['status' => ['required', 'in:'.$nextStatus]]);

        $store = $this->activeStore($request);
        DB::transaction(function () use ($request, $reference, $validated, $store): void {
            $persistedOrder = Order::query()->where('reference', $reference)->lockForUpdate()->firstOrFail();
            abort_if($persistedOrder->status === 'ملغى', 422);

            $items = $persistedOrder->items;
            $statuses = [];
            foreach ($items as &$item) {
                if ($this->itemBelongsToSeller($item, $request, $store)) {
                    $currentStatus = $item['seller_status'] ?? $persistedOrder->status;
                    abort_unless($this->nextStatus($currentStatus) === $validated['status'], 422);

                    $item['seller_status'] = $validated['status'];
                    $item['seller_history'] ??= [];
                    $item['seller_history'][] = ['status' => $validated['status'], 'at' => now()->format('Y-m-d H:i')];
                }

                $statuses[] = $item['seller_status'] ?? $persistedOrder->status;
            }
            unset($item);

            $orderStatus = $this->aggregateOrderStatus($statuses);
            $history = $persistedOrder->history;
            if ($orderStatus !== $persistedOrder->status) {
                $history[] = ['status' => $orderStatus, 'at' => now()->format('Y-m-d H:i')];
            }
            $persistedOrder->update([
                'items' => $items,
                'status' => $orderStatus,
                'history' => $history,
            ]);
        });

        return redirect()->route('seller.orders.show', $reference)->with('status', 'تم تحديث حالة الطلب.');
    }

    // يعرض بيانات ملف المتجر المعتمد أو نموذج البيانات المؤقتة.
    public function profile(Request $request): View
    {
        return view('seller.profile', ['profile' => $this->sellerProfile($request)]);
    }

    // يحدث ملف المتجر المعتمد ويحفظه في طلب الانضمام.
    public function updateProfile(Request $request): RedirectResponse
    {
        $profile = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'craft' => ['required', 'string', 'max:100'],
            'governorate' => ['required', 'string', 'in:'.implode(',', SanaaLocations::governorates())],
            'city' => ['required', 'string', 'in:'.implode(',', array_values(array_unique(array_merge(
                SanaaLocations::districts('أمانة العاصمة'),
                SanaaLocations::districts('محافظة صنعاء'),
            ))))],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'about' => ['required', 'string', 'min:20', 'max:600'],
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^[0-9+()\-\s]+$/'],
            'logo_url' => ['nullable', 'url', 'max:500'],
            'banner_url' => ['nullable', 'url', 'max:500'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);
        $store = $this->activeStore($request);
        if ($store !== null) {
            $store->update([
                'shop_name' => $profile['name'],
                'craft' => $profile['craft'],
                'governorate' => $profile['governorate'],
                'city' => $profile['city'],
                'latitude' => $profile['latitude'],
                'longitude' => $profile['longitude'],
                'about' => $profile['about'],
                'phone' => $profile['phone'],
                'logo_url' => $profile['logo_url'] ?? null,
                'banner_url' => $profile['banner_url'] ?? null,
                'website' => $profile['website'] ?? null,
            ]);
        } else {
            $request->session()->put('seller_profile', $profile);
        }

        return redirect()->route('seller.profile')->with('status', 'تم تحديث ملف المشروع.');
    }

    public function selectStore(Request $request): RedirectResponse
    {
        $validated = $request->validate(['store_id' => ['required', 'integer']]);
        $store = $request->user()->sellerApplications()
            ->where('status', 'approved')
            ->findOrFail($validated['store_id']);
        $request->session()->put('active_seller_store_id', $store->id);

        return redirect()->route('seller.dashboard')->with('status', 'تم التبديل إلى متجر '.$store->shop_name.'.');
    }

    // يجلب منتجات البائع من قاعدة البيانات ويجهزها للعرض.
    private function sellerProducts(Request $request): array
    {
        $store = $this->activeStore($request);
        $products = $request->user()->products();
        $store === null
            ? $products->whereNull('seller_application_id')
            : $products->where('seller_application_id', $store->id);

        return $products->latest('id')->get()
            ->map(fn (Product $product): array => $product->toViewData())->all();
    }

    // يبحث عن منتج لبائع واحد ولا يسمح بالوصول لمنتجات بائع آخر.
    private function findSellerProduct(Request $request, string $slug): ?array
    {
        foreach ($this->sellerProducts($request) as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    // يتحقق من حقول المنتج والسعر والصورة والمخزون والقيم المسموحة.
    private function validateProduct(Request $request): array
    {
        $isCreating = $request->isMethod('POST');

        return $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'category' => ['required', 'string', 'in:'.implode(',', array_column($this->catalog->categories(), 'name'))],
            'price' => ['required', 'integer', 'min:1', 'max:100000000'],
            'city' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:500'],
            'image' => [
                'nullable',
                ...($isCreating ? ['required_without:image_url'] : []),
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'image_url' => [
                'nullable',
                ...($isCreating ? ['required_without:image'] : []),
                'url:https',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    if ($request->hasFile('image') && filled($value)) {
                        $fail('اختر ملف صورة أو رابطًا، ولا تستخدم الخيارين معًا.');
                    }
                },
            ],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);
    }

    // يجهز بيانات المنتج للحفظ ويربطه بمالك المتجر وبياناته الأساسية.
    private function normalizeProduct(array $product, string $slug, array $profile, int $sellerId, ?SellerApplication $store): array
    {
        $product['slug'] = $slug;
        $product['artisan'] = $profile['name'];
        $product['artisan_slug'] = $store?->store_slug ?? 'seller-'.$sellerId;
        $product['rating'] = 'جديد';
        $product['story'] = $product['description'];
        $product['seller_user_id'] = $sellerId;
        $product['seller_application_id'] = $store?->id;

        return $product;
    }

    // يجمع طلبات المنتجات التي تخص البائع ويجهز الإجماليات التابعة له.
    private function sellerOrders(Request $request): array
    {
        $sellerOrders = [];
        $store = $this->activeStore($request);

        foreach (Order::query()->latest()->get() as $persistedOrder) {
            $order = $persistedOrder->toViewData();
            $items = array_values(array_filter(
                $order['items'],
                fn (array $item): bool => $this->itemBelongsToSeller($item, $request, $store),
            ));
            if ($items === []) {
                continue;
            }

            foreach ($items as &$item) {
                $item['seller_status'] ??= $order['status'];
            }
            unset($item);

            $order['items'] = $items;
            $order['status'] = $this->aggregateOrderStatus(array_column($items, 'seller_status'));
            $order['subtotal'] = array_sum(array_map(fn (array $item): int => $item['price'] * $item['quantity'], $items));
            $order['total'] = $order['subtotal'];
            $sellerOrders[$order['reference']] = $order;
        }

        return $sellerOrders;
    }

    private function itemBelongsToSeller(array $item, Request $request, ?SellerApplication $store): bool
    {
        return $request->user()->is_admin
            || ($store !== null
                ? (int) ($item['seller_application_id'] ?? 0) === (int) $store->id
                : (int) ($item['seller_user_id'] ?? 0) === (int) $request->user()->id
                    && empty($item['seller_application_id']));
    }

    private function aggregateOrderStatus(array $statuses): string
    {
        $orderedStatuses = array_values(array_filter(
            self::ORDER_STATUSES,
            fn (string $status): bool => in_array($status, $statuses, true),
        ));

        return $orderedStatuses[0] ?? ($statuses[0] ?? self::ORDER_STATUSES[0]);
    }

    // يجلب بيانات المتجر من طلب الانضمام المعتمد أو الجلسة المؤقتة.
    private function sellerProfile(Request $request): array
    {
        $application = $this->activeStore($request);
        if ($application !== null) {
            return [
                'name' => $application->shop_name,
                'store_slug' => $application->store_slug,
                'craft' => $application->craft,
                'governorate' => $application->governorate,
                'city' => $application->city,
                'latitude' => $application->latitude,
                'longitude' => $application->longitude,
                'about' => $application->about,
                'phone' => $application->phone,
                'logo_url' => $application->logo_url,
                'banner_url' => $application->banner_url,
                'website' => $application->website,
            ];
        }

        return $request->session()->get('seller_profile', [
            'name' => $request->user()->name,
            'store_slug' => null,
            'craft' => 'فخار وخزف يدوي',
            'governorate' => 'أمانة العاصمة',
            'city' => 'صنعاء القديمة',
            'latitude' => null,
            'longitude' => null,
            'about' => 'ورشة عائلية تعمل على تشكيل قطع خزفية للاستخدام اليومي، مع اهتمام بالتفاصيل والألوان الهادئة.',
            'phone' => '+967 7XX XXX XXX',
            'logo_url' => null,
            'banner_url' => null,
            'website' => null,
        ]);
    }

    private function activeStore(Request $request): ?SellerApplication
    {
        $stores = $request->user()->sellerApplications()->where('status', 'approved');
        $selectedStoreId = $request->session()->get('active_seller_store_id');
        $store = $selectedStoreId === null ? null : $stores->find($selectedStoreId);

        if ($store === null) {
            $store = $request->user()->sellerApplications()->where('status', 'approved')->oldest('id')->first();
        }

        if ($store === null) {
            $request->session()->forget('active_seller_store_id');
        } else {
            $request->session()->put('active_seller_store_id', $store->id);
        }

        return $store;
    }

    // يحسب الحالة التالية في سلسلة حالات تجهيز الطلب.
    private function nextStatus(string $current): ?string
    {
        $index = array_search($current, self::ORDER_STATUSES, true);

        return $index === false ? null : (self::ORDER_STATUSES[$index + 1] ?? null);
    }

    // يحسب مبيعات الأيام الماضية لتقرير لوحة البائع.
    private function dailySales(array $orders): array
    {
        return array_map(function (int $daysAgo) use ($orders): array {
            $date = now()->subDays($daysAgo);
            $dateKey = $date->format('Y-m-d');
            $sales = array_sum(array_map(
                fn (array $order): int => $order['status'] === 'تم التسليم' && substr($order['created_at'] ?? '', 0, 10) === $dateKey ? $order['total'] : 0,
                $orders,
            ));

            return ['label' => $date->format('d/m'), 'sales' => $sales];
        }, range(6, 0));
    }
}
