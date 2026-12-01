<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\DemoCatalog;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\YemeniDemoStoresSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontPagesTest extends TestCase
{
    use RefreshDatabase;

    // يجهز قاعدة الاختبار ويزرع كتالوج العرض قبل كل سيناريو.
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoCatalogSeeder::class);
        Storage::fake('public');
    }

    // يتأكد أن صفحات المتجر تظهر عربية واتجاهها من اليمين إلى اليسار.
    public function test_storefront_pages_render_in_arabic(): void
    {
        foreach (['/', '/products', '/cart', '/login', '/register'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('lang="ar"', false)
                ->assertSee('dir="rtl"', false)
                ->assertDontSee('تجريبي')
                ->assertDontSee('قيد التطوير');
        }
    }

    // يفحص رابط بدء البيع ومساحة البائع في التنقل.
    public function test_storefront_navigation_links_to_the_seller_workspace(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('ابدأ البيع')
            ->assertSee(route('seller-application.show'));
    }

    // يفحص عرض صفحات تفاصيل المنتج والحرفي.
    public function test_product_detail_and_artisan_pages_render(): void
    {
        $this->get('/products/blue-rim-plates')
            ->assertOk()
            ->assertSee('أطباق خزفية بحواف زرقاء');

        $this->get('/artisans/warshat-teen')
            ->assertOk()
            ->assertSee('ورشة طين');
    }

    public function test_approved_artisan_page_displays_the_saved_map_location(): void
    {
        $seller = User::factory()->create(['is_seller' => true]);
        $application = $seller->sellerApplications()->create([
            'shop_name' => 'ورشة ريم',
            'store_slug' => 'warshat-reem',
            'craft' => 'فخار يدوي',
            'governorate' => 'صنعاء',
            'city' => 'صنعاء القديمة',
            'latitude' => '15.3694',
            'longitude' => '44.191',
            'about' => 'ورشة تصنع قطعًا خزفية يدوية بتفاصيل محلية جميلة.',
            'phone' => '+967 700000000',
            'status' => 'approved',
        ]);
        Product::query()->where('slug', 'blue-rim-plates')->update([
            'seller_user_id' => $seller->id,
            'seller_application_id' => $application->id,
            'artisan_slug' => $application->store_slug,
        ]);
        $this->assertSame(15.3694, $application->fresh()->latitude);

        $this->get("/artisans/{$application->store_slug}")
            ->assertOk()
            ->assertSee('data-location-viewer', false)
            ->assertSee('15.37')
            ->assertSee('44.19');
    }

    public function test_seller_can_switch_stores_and_only_sees_selected_store_products(): void
    {
        $seller = User::factory()->create(['is_seller' => true]);
        $firstStore = $seller->sellerApplications()->create([
            'shop_name' => 'ورشة أولى',
            'store_slug' => 'first-shop',
            'craft' => 'فخار',
            'governorate' => 'صنعاء',
            'city' => 'صنعاء',
            'latitude' => '15.3694',
            'longitude' => '44.191',
            'about' => 'متجر أول لبيع المنتجات اليدوية المصنوعة محليًا.',
            'phone' => '+967 700000000',
            'status' => 'approved',
        ]);
        $secondStore = $seller->sellerApplications()->create([
            'shop_name' => 'ورشة ثانية',
            'store_slug' => 'second-shop',
            'craft' => 'نسيج',
            'governorate' => 'تعز',
            'city' => 'تعز',
            'latitude' => '13.5795',
            'longitude' => '44.0209',
            'about' => 'متجر ثان لبيع المنتجات اليدوية المصنوعة محليًا.',
            'phone' => '+967 700000000',
            'status' => 'approved',
        ]);
        Product::query()->where('slug', 'blue-rim-plates')->update([
            'seller_user_id' => $seller->id,
            'seller_application_id' => $firstStore->id,
            'artisan' => $firstStore->shop_name,
            'artisan_slug' => $firstStore->store_slug,
        ]);

        $this->actingAs($seller)->withSession(['active_seller_store_id' => $secondStore->id])
            ->post('/seller/products', [
                'name' => 'وشاح منسوج يدويًا',
                'category' => 'نسيج وتطريز',
                'price' => 5000,
                'city' => 'تعز',
                'description' => 'وشاح منسوج يدويًا بخيوط ملونة وخامة ناعمة.',
                'image' => UploadedFile::fake()->image('scarf.jpg'),
                'stock' => 4,
            ])->assertRedirect('/seller/products');

        $secondProduct = $seller->products()->where('name', 'وشاح منسوج يدويًا')->firstOrFail();
        $this->assertSame($secondStore->id, $secondProduct->seller_application_id);
        $this->assertSame($secondStore->store_slug, $secondProduct->artisan_slug);
        $this->get('/seller/products')
            ->assertOk()
            ->assertSee('وشاح منسوج يدويًا')
            ->assertDontSee('أطباق خزفية بحواف زرقاء');

        $this->post('/seller/stores/active', ['store_id' => $firstStore->id])
            ->assertRedirect('/seller')
            ->assertSessionHas('active_seller_store_id', $firstStore->id);
        $this->get('/seller/products')
            ->assertOk()
            ->assertSee('أطباق خزفية بحواف زرقاء')
            ->assertDontSee('وشاح منسوج يدويًا');

        $this->actingAs(User::factory()->create(['is_seller' => true]))
            ->post('/seller/stores/active', ['store_id' => $firstStore->id])
            ->assertNotFound();
    }

    public function test_store_order_statuses_are_independent_and_customer_sees_overall_progress(): void
    {
        $seller = User::factory()->create(['is_seller' => true]);
        $storeData = [
            'craft' => 'فخار',
            'governorate' => 'صنعاء',
            'city' => 'صنعاء',
            'latitude' => '15.3694',
            'longitude' => '44.191',
            'about' => 'ورشة حرفية تصنع منتجات يدوية محلية.',
            'phone' => '+967 700000000',
            'status' => 'approved',
        ];
        $firstStore = $seller->sellerApplications()->create([
            ...$storeData,
            'shop_name' => 'ورشة أولى',
            'store_slug' => 'first-workshop',
        ]);
        $secondStore = $seller->sellerApplications()->create([
            ...$storeData,
            'shop_name' => 'ورشة ثانية',
            'store_slug' => 'second-workshop',
        ]);
        $firstProduct = Product::query()->where('slug', 'blue-rim-plates')->firstOrFail();
        $firstProduct->update([
            'seller_user_id' => $seller->id,
            'seller_application_id' => $firstStore->id,
            'artisan' => $firstStore->shop_name,
            'artisan_slug' => $firstStore->store_slug,
        ]);
        $secondProduct = Product::query()->create([
            'seller_user_id' => $seller->id,
            'seller_application_id' => $secondStore->id,
            'slug' => 'second-store-status-product',
            'name' => 'منتج المتجر الثاني',
            'category' => 'فخار وخزف',
            'price' => 1000,
            'city' => $secondStore->city,
            'artisan' => $secondStore->shop_name,
            'artisan_slug' => $secondStore->store_slug,
            'rating' => 'جديد',
            'image' => $firstProduct->image,
            'description' => 'منتج مصنوع يدويًا بعناية من حرفيي اليمن.',
            'story' => 'منتج مصنوع يدويًا بعناية من حرفيي اليمن.',
            'stock' => 5,
        ]);

        $customer = User::factory()->create();
        $address = $this->createAddress($customer);
        $this->actingAs($customer);
        $this->post("/cart/{$firstProduct->slug}");
        $this->post("/cart/{$secondProduct->slug}");
        $this->post('/checkout', [
            'address_id' => $address->id,
            'payment_method' => 'cash_on_delivery',
        ])->assertRedirect();
        $order = $customer->orders()->firstOrFail();

        $this->actingAs($seller)->post('/seller/stores/active', ['store_id' => $firstStore->id]);
        $this->patch("/seller/orders/{$order->reference}", ['status' => 'قيد التجهيز'])
            ->assertRedirect("/seller/orders/{$order->reference}");

        $items = $order->fresh()->items;
        $firstItem = collect($items)->firstWhere('seller_application_id', $firstStore->id);
        $secondItem = collect($items)->firstWhere('seller_application_id', $secondStore->id);
        $this->assertSame('قيد التجهيز', $firstItem['seller_status']);
        $this->assertArrayNotHasKey('seller_status', $secondItem);
        $this->assertSame('بانتظار قبول البائع', $order->fresh()->status);

        $this->actingAs($customer)->post("/account/orders/{$order->reference}/cancel", [
            'reason' => 'أرغب في إلغاء الطلب',
        ])->assertStatus(422);

        $this->actingAs($seller)->post('/seller/stores/active', ['store_id' => $secondStore->id]);
        $this->get("/seller/orders/{$order->reference}")
            ->assertOk()
            ->assertSee('بانتظار قبول البائع');
        $this->patch("/seller/orders/{$order->reference}", ['status' => 'قيد التجهيز'])
            ->assertRedirect("/seller/orders/{$order->reference}");

        $this->post('/seller/stores/active', ['store_id' => $firstStore->id]);
        $this->patch("/seller/orders/{$order->reference}", ['status' => 'جاهز للاستلام من المندوب'])
            ->assertRedirect("/seller/orders/{$order->reference}");
        $this->assertSame('قيد التجهيز', $order->fresh()->status);
    }

    // يفحص تصفية كتالوج المنتجات وترتيبه بالسعر.
    public function test_product_catalog_filters_by_category_and_sorts_by_price(): void
    {
        $this->get('/products?category=فخار وخزف&sort=price')
            ->assertOk()
            ->assertSee('أطباق خزفية بحواف زرقاء')
            ->assertDontSee('قهوة لاتيه برسمة فنية')
            ->assertDontSee('شريحة بطيخ أحمر طازجة');
    }

    // يطابق مسارات الصور المحلية ووصف بيانات العرض مع اسم كل منتج.
    public function test_demo_product_images_and_descriptions_match_the_products(): void
    {
        $catalog = app(DemoCatalog::class);
        $products = collect($catalog->products())->keyBy('slug');

        $this->assertSame('/images/demo/blue-rim-plates.jpg', $products['blue-rim-plates']['image']);
        $this->assertStringContainsString('أطباق خزفية', $products['blue-rim-plates']['description']);
        $this->assertSame('/images/demo/sanaani-shawl.jpg', $products['sanaani-shawl']['image']);
        $this->assertStringContainsString('نسيج', $products['sanaani-shawl']['description']);
        $this->assertSame('/images/demo/fresh-watermelon.jpg', $products['fresh-watermelon']['image']);
        $this->assertStringContainsString('بطيخ', $products['fresh-watermelon']['description']);
        $this->assertSame('/images/demo/silver-earrings.jpg', $products['silver-earrings']['image']);
        $this->assertStringContainsString('أقراط', $products['silver-earrings']['description']);
        $this->assertSame('/images/demo/latte-art-coffee.jpg', $products['latte-art-coffee']['image']);
        $this->assertStringContainsString('أكواب قهوة', $products['latte-art-coffee']['description']);
    }

    // يتأكد أن مزرع الكتالوج يحفظ المنتجات ويستخدمها الواجهة دون استبدال تعديل مخزون موجود.
    public function test_seeded_catalog_products_are_persisted_and_used_by_the_storefront(): void
    {
        $this->assertDatabaseCount('products', 5);

        Product::query()->where('slug', 'blue-rim-plates')->update(['stock' => 2]);
        $this->seed(DemoCatalogSeeder::class);
        $this->assertSame(2, Product::query()->where('slug', 'blue-rim-plates')->firstOrFail()->stock);

        $this->get('/')
            ->assertOk()
            ->assertSee('أطباق خزفية بحواف زرقاء');
        $this->get('/products/fresh-watermelon')
            ->assertOk()
            ->assertSee('شريحة بطيخ أحمر طازجة');
    }

    public function test_yemeni_demo_stores_have_90_matching_product_images_and_sources(): void
    {
        $this->seed(YemeniDemoStoresSeeder::class);

        $this->assertDatabaseCount('seller_applications', 18);
        $products = Product::query()
            ->whereNotNull('seller_application_id')
            ->get();
        $this->assertCount(90, $products);
        $this->assertSame(3, $products->whereNotNull('image_source_url')->count());

        foreach ($products as $product) {
            $this->assertStringContainsString('/images/demo/products/', $product->image);
            $imagePath = public_path(ltrim($product->image, '/'));
            $this->assertFileExists($imagePath);
            $this->assertNotEmpty($product->description);
            $this->assertNotEmpty($product->name);

            if (str_ends_with($product->image, '.svg')) {
                $svg = file_get_contents($imagePath);
                $this->assertIsString($svg);
                $this->assertStringContainsString(
                    '<title>'.htmlspecialchars($product->name, ENT_QUOTES | ENT_XML1, 'UTF-8').'</title>',
                    $svg,
                );
                $this->assertMatchesRegularExpression('/data-product-kind="[a-z-]+"/', $svg);
                $this->assertStringNotContainsString('صورة تجريبية مطابقة للقطعة', $svg);

                continue;
            }

            $this->assertNotEmpty($product->image_source_url);
            $this->assertNotEmpty($product->image_attribution);
            $this->assertNotEmpty($product->image_license);
            $this->assertNotEmpty($product->image_license_url);
        }

        $incense = $products->firstWhere('name', 'بخور يمني فاخر');
        $flatbread = $products->firstWhere('name', 'خبز طاوة');
        $this->assertNotNull($incense);
        $this->assertNotNull($flatbread);
        $this->assertStringContainsString('data-product-kind="incense-material"', file_get_contents(public_path(ltrim($incense->image, '/'))));
        $this->assertStringContainsString('data-product-kind="flatbread"', file_get_contents(public_path(ltrim($flatbread->image, '/'))));

        $bintAlSahn = $products->firstWhere('name', 'بنت الصحن');
        $this->assertSame('/images/demo/products/bint-al-sahn.png', $bintAlSahn->image);
        $this->get('/products/'.$bintAlSahn->slug)
            ->assertOk()
            ->assertSee('CC BY-SA 3.0')
            ->assertSee('commons.wikimedia.org', false)
            ->assertSee('Bint al Sahn by Rukn950');
    }

    // يفحص إضافة منتج للسلة وحذفه منها.
    public function test_demo_cart_can_add_and_remove_a_product(): void
    {
        $this->post('/cart/blue-rim-plates')
            ->assertRedirect('/cart');

        $this->get('/cart')
            ->assertOk()
            ->assertSee('أطباق خزفية بحواف زرقاء');

        $this->delete('/cart/blue-rim-plates')
            ->assertRedirect('/cart');

        $this->get('/cart')
            ->assertOk()
            ->assertSee('ما زالت السلة فارغة');
    }

    // يفحص عرض صفحات الحساب والملف والعناوين والمفضلة.
    public function test_customer_account_pages_render(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/account', '/account/profile', '/account/addresses', '/account/favorites'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('dir="rtl"', false);
        }
    }

    // يفحص إضافة عنوان يمني وتعيين عنوان افتراضي وحذفه لعزل بيانات المستخدم.
    public function test_customer_can_add_and_set_a_yemeni_delivery_address(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/account/addresses', [
            'label' => 'العمل',
            'governorate' => 'أمانة العاصمة',
            'city' => 'معين',
            'district' => 'حي حدة',
            'landmark' => 'بجوار السوق',
            'phone' => '+967 700 000 000',
            'note' => 'الاتصال عند الوصول',
            'latitude' => '15.3694',
            'longitude' => '44.1910',
        ])->assertRedirect('/account/addresses');

        $response = $this->get('/account/addresses')
            ->assertOk()
            ->assertSee('العمل')
            ->assertSee('معين');

        $firstAddress = $user->addresses()->firstOrFail();
        $this->assertTrue($firstAddress->is_default);
        $this->post('/account/addresses', [
            'label' => 'المنزل',
            'governorate' => 'محافظة صنعاء',
            'city' => 'بني مطر',
            'district' => 'متن',
            'landmark' => 'بجوار الجامعة',
            'phone' => '+967 700 000 001',
            'latitude' => '15.3900',
            'longitude' => '44.1800',
        ])->assertRedirect('/account/addresses');
        $addressId = $user->addresses()->latest('id')->firstOrFail()->id;
        $this->put("/account/addresses/{$addressId}/default")
            ->assertRedirect('/account/addresses');

        $this->assertTrue($user->addresses()->findOrFail($addressId)->is_default);
        $this->assertFalse($firstAddress->fresh()->is_default);

        $this->post('/logout')->assertRedirect('/');
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $this->get('/account/addresses')->assertOk()->assertSee('المنزل');

        $this->actingAs(User::factory()->create())
            ->delete("/account/addresses/{$addressId}")
            ->assertNotFound();

        $this->actingAs($user)
            ->delete("/account/addresses/{$addressId}")
            ->assertRedirect('/account/addresses');
        $this->assertTrue($firstAddress->fresh()->is_default);

        $this->actingAs(User::factory()->create())
            ->put("/account/addresses/{$addressId}/default")
            ->assertNotFound();
    }

    // يفحص تحديث بيانات ملف العميل وحفظها في حساب المستخدم.
    public function test_customer_profile_changes_are_saved_to_the_user_record(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'ريم الجديدة',
            'email' => 'reem.new@example.com',
            'phone' => '+967 700 000 000',
        ])->assertRedirect('/account/profile');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'ريم الجديدة',
            'email' => 'reem.new@example.com',
            'phone' => '+967 700 000 000',
        ]);
    }

    // يفحص إنشاء الطلب وحجز المخزون ومتابعة حالة سجل الطلب.
    public function test_customer_can_place_and_track_an_order(): void
    {
        $user = User::factory()->create();
        $address = $this->createAddress($user);
        $this->actingAs($user);

        $this->post('/cart/blue-rim-plates')->assertRedirect('/cart');
        $this->get('/checkout')
            ->assertOk()
            ->assertSee('أطباق خزفية بحواف زرقاء');

        $this->post('/checkout', [
            'address_id' => $address->id,
            'payment_method' => 'cash_on_delivery',
            'customer_note' => 'الاتصال قبل الوصول',
        ])->assertRedirect();

        $order = $user->orders()->firstOrFail()->toViewData();
        $reference = $order['reference'];

        $this->assertSame(8500, $order['items'][0]['price']);
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'reference' => $reference,
            'total' => 10500,
        ]);
        $this->assertDatabaseHas('products', [
            'slug' => 'blue-rim-plates',
            'stock' => 3,
        ]);
        $this->assertSame([], session('cart_items', []));
        $this->get("/orders/{$reference}/confirmation")
            ->assertOk()
            ->assertSee($reference);
        $this->get('/account/orders')
            ->assertOk()
            ->assertSee($reference);
        $this->get("/account/orders/{$reference}")
            ->assertOk()
            ->assertSee('الاتصال قبل الوصول');
        $this->post('/logout')->assertRedirect('/');
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/account');
        $this->get('/account/orders')->assertOk()->assertSee($reference);
        $this->get('/account/orders/BA-UNKNOWN')
            ->assertNotFound();

        $otherCustomer = User::factory()->create();
        $this->actingAs($otherCustomer)->get("/account/orders/{$reference}")->assertNotFound();
    }

    // يمنع إتمام الطلب إذا كانت السلة فارغة.
    public function test_checkout_redirects_when_the_cart_is_empty(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())
            ->get('/checkout')
            ->assertRedirect('/cart');
    }

    public function test_jib_wallet_checkout_is_labeled_as_a_mock_and_not_paid(): void
    {
        $customer = User::factory()->create();
        $address = $this->createAddress($customer);
        $this->actingAs($customer);
        $this->post('/cart/blue-rim-plates');

        $this->get('/checkout')
            ->assertOk()
            ->assertSee('محفظة جيب')
            ->assertSee('لن يتم خصم أي مبلغ');

        $this->post('/checkout', [
            'address_id' => $address->id,
            'payment_method' => 'jib_wallet',
        ])->assertRedirect();

        $order = $customer->orders()->firstOrFail();
        $this->assertSame('محفظة جيب (تجريبية)', $order->payment_method);
        $this->assertSame('محاكاة - غير مدفوع', $order->payment_status);

        $this->get("/orders/{$order->reference}/confirmation")
            ->assertOk()
            ->assertSee('محفظة جيب (تجريبية)');
    }

    public function test_image_search_accepts_an_uploaded_image_and_returns_catalog_results(): void
    {
        config([
            'services.visual_search.gemini_api_key' => 'test-gemini-key',
            'services.visual_search.gemini_model' => 'gemini-2.5-flash',
        ]);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'ranked' => [
                                    ['slug' => 'blue-rim-plates', 'score' => 1.0],
                                ],
                            ]),
                        ]],
                    ],
                ]],
            ]),
        ]);

        $image = new UploadedFile(
            public_path('images/demo/blue-rim-plates.jpg'),
            'blue-rim-plates.jpg',
            'image/jpeg',
            null,
            true,
        );

        $this->post('/products/search-image', [
            'image' => $image,
        ])->assertOk()
            ->assertSee('بحث بصري وذكاء اصطناعي')
            ->assertSee('ابحث بالصورة')
            ->assertSee('أطباق خزفية بحواف زرقاء')
            ->assertSee('مطابقة 100%')
            ->assertSee('تم تحليل الصورة وترتيب المنتجات باستخدام Gemini.');

        Http::assertSent(fn (ClientRequest $request): bool => str_contains(
            $request->url(),
            '/models/gemini-2.5-flash:generateContent',
        ) && $request->hasHeader('x-goog-api-key', 'test-gemini-key')
            && data_get($request->data(), 'contents.0.parts.1.inline_data.mime_type') === 'image/jpeg');

        $this->assertSame([], Storage::disk('public')->allFiles('visual-search'));
    }

    public function test_image_search_shows_a_clear_error_when_gemini_rejects_the_request(): void
    {
        config(['services.visual_search.gemini_api_key' => 'test-gemini-key']);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['message' => 'Invalid API key'],
            ], 403),
        ]);

        $image = new UploadedFile(
            public_path('images/demo/blue-rim-plates.jpg'),
            'blue-rim-plates.jpg',
            'image/jpeg',
            null,
            true,
        );

        $this->post('/products/search-image', ['image' => $image])
            ->assertOk()
            ->assertSee('تعذر البحث باستخدام Gemini. تحقق من مفتاح API والاتصال ثم أعد المحاولة.');
    }

    // يشترط عنوان توصيل مملوك للمستخدم ويحظر عنوان حساب آخر.
    public function test_checkout_requires_a_saved_address_and_rejects_another_users_address(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/cart/blue-rim-plates');

        $this->get('/checkout')
            ->assertRedirect('/account/addresses')
            ->assertSessionHas('status', 'أضف عنوان توصيل قبل إتمام الطلب.');

        $anotherUserAddress = $this->createAddress(User::factory()->create());
        $this->post('/checkout', [
            'address_id' => $anotherUserAddress->id,
            'payment_method' => 'cash_on_delivery',
        ])->assertSessionHasErrors('address_id');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(['blue-rim-plates' => 1], session('cart_items'));
    }

    // يرفض الطلب إذا تجاوزت الكمية المخزون ولا ينشئ سجل طلب جديد.
    public function test_checkout_rejects_unavailable_stock_without_creating_an_order(): void
    {
        $user = User::factory()->create();
        $address = $this->createAddress($user);
        $this->actingAs($user);
        $this->post('/cart/blue-rim-plates', ['quantity' => 5]);

        $this->post('/checkout', [
            'address_id' => $address->id,
            'payment_method' => 'cash_on_delivery',
        ])->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', ['slug' => 'blue-rim-plates', 'stock' => 4]);
        $this->assertSame(['blue-rim-plates' => 5], session('cart_items'));
    }

    // يفحص صفحات البائع واتجاهها وحالاتها العربية.
    public function test_seller_pages_render_in_arabic(): void
    {
        $this->actingAs(User::factory()->create(['is_seller' => true]));

        foreach ([
            '/seller',
            '/seller/products',
            '/seller/products/create',
            '/seller/orders',
            '/seller/inventory',
            '/seller/reports',
            '/seller/profile',
        ] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('dir="rtl"', false);
        }

        $this->get('/seller/products/create')
            ->assertSee('data-product-image-input', false)
            ->assertSee('data-product-image-url', false)
            ->assertSee('data-product-image-preview', false);
    }

    // يفحص إنشاء البائع منتجا ومنع تعديل منتج لبائع آخر.
    public function test_seller_can_create_a_product_and_cannot_edit_another_seller_product(): void
    {
        $seller = User::factory()->create(['name' => 'ورشة طين', 'is_seller' => true]);
        $this->actingAs($seller);

        $this->post('/seller/products', [
            'name' => 'صحن خزفي صغير',
            'category' => 'فخار وخزف',
            'price' => 6500,
            'city' => 'صنعاء القديمة',
            'description' => 'صحن خزفي صغير بتصميم هادئ للاستخدام اليومي.',
            'image' => UploadedFile::fake()->image('product.jpg'),
            'stock' => 3,
        ])->assertRedirect('/seller/products');

        $product = $seller->products()->firstOrFail()->toViewData();
        $this->assertSame('ورشة طين', $product['artisan']);
        $this->assertStringStartsWith('/storage/products/', $product['image']);
        Storage::disk('public')->assertExists(substr($product['image'], strlen('/storage/')));
        $this->assertDatabaseHas('products', [
            'seller_user_id' => $seller->id,
            'slug' => $product['slug'],
            'image' => $product['image'],
            'stock' => 3,
        ]);
        $this->get('/seller/products/silver-earrings/edit')->assertNotFound();

        $otherSeller = User::factory()->create(['is_seller' => true]);
        $this->actingAs($otherSeller)
            ->get("/seller/products/{$product['slug']}/edit")
            ->assertNotFound();

        $this->actingAs($seller)
            ->put("/seller/products/{$product['slug']}", [
                'name' => 'صحن خزفي أزرق',
                'category' => 'فخار وخزف',
                'price' => 7000,
                'city' => 'صنعاء القديمة',
                'description' => 'صحن خزفي أزرق مصنوع يدويًا للاستعمال اليومي.',
                'stock' => 5,
            ])->assertRedirect('/seller/products');

        $this->assertSame('صحن خزفي أزرق', $seller->products()->firstOrFail()->name);
    }

    // يرفض حفظ منتج البائع إذا لم يرفق ملف صورة أو رابطًا آمنًا.
    public function test_seller_product_requires_an_image_file_or_url(): void
    {
        $this->actingAs(User::factory()->create(['is_seller' => true]));

        $this->post('/seller/products', [
            'name' => 'كوب خزفي صغير',
            'category' => 'فخار وخزف',
            'price' => 4200,
            'city' => 'صنعاء القديمة',
            'description' => 'كوب خزفي مصنوع يدويًا للاستعمال اليومي.',
            'stock' => 2,
        ])->assertSessionHasErrors(['image', 'image_url']);
    }

    public function test_seller_can_create_and_update_a_product_with_an_https_image_url(): void
    {
        $seller = User::factory()->create(['is_seller' => true]);
        $this->actingAs($seller)->post('/seller/products', [
            'name' => 'كوب خزفي برابط',
            'category' => 'فخار وخزف',
            'price' => 4200,
            'city' => 'صنعاء القديمة',
            'description' => 'كوب خزفي مصنوع يدويًا مع صورة من رابط آمن.',
            'image_url' => 'https://images.example.com/pottery-cup.jpg',
            'stock' => 2,
        ])->assertRedirect('/seller/products');

        $product = $seller->products()->firstOrFail();
        $this->assertSame('https://images.example.com/pottery-cup.jpg', $product->image);

        $product->update([
            'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Example.jpg',
            'image_attribution' => 'Example image attribution',
            'image_license' => 'CC BY-SA 4.0',
            'image_license_url' => 'https://creativecommons.org/licenses/by-sa/4.0/',
        ]);
        $this->put("/seller/products/{$product->slug}", [
            'name' => 'كوب خزفي برابط محدث',
            'category' => 'فخار وخزف',
            'price' => 4500,
            'city' => 'صنعاء القديمة',
            'description' => 'كوب خزفي يدوي مع رابط صورة آمن ومحدث.',
            'image_url' => 'https://images.example.com/updated-cup.webp',
            'stock' => 3,
        ])->assertRedirect('/seller/products');

        $this->assertSame('https://images.example.com/updated-cup.webp', $product->fresh()->image);
        $this->assertNull($product->fresh()->image_source_url);
        $this->assertNull($product->fresh()->image_attribution);

        $this->put("/seller/products/{$product->slug}", [
            'name' => 'كوب خزفي برابط محدث',
            'category' => 'فخار وخزف',
            'price' => 4500,
            'city' => 'صنعاء القديمة',
            'description' => 'كوب خزفي يدوي مع رابط صورة آمن ومحدث.',
            'image_url' => 'http://images.example.com/insecure-cup.jpg',
            'stock' => 3,
        ])->assertSessionHasErrors('image_url');
    }

    // يفحص عرض تنبيهات المخزون المنخفض في صفحة مخزون البائع.
    public function test_seller_inventory_page_shows_low_stock_from_demo_products(): void
    {
        $this->actingAs(User::factory()->create(['is_seller' => true]));

        $this->post('/seller/products', [
            'name' => 'كوب خزفي صغير',
            'category' => 'فخار وخزف',
            'price' => 4200,
            'city' => 'صنعاء القديمة',
            'description' => 'كوب خزفي مصنوع يدويًا للاستعمال اليومي.',
            'image' => UploadedFile::fake()->image('product.jpg'),
            'stock' => 2,
        ])->assertRedirect('/seller/products');

        $this->get('/seller/inventory')
            ->assertOk()
            ->assertSee('مخزون المتجر')
            ->assertSee('كوب خزفي صغير')
            ->assertSee('كمية منخفضة')
            ->assertSee('2 <small>قطعة</small>', false);
    }

    // يفحص أن البائع يرى ويحدث طلبات منتجاته فقط.
    public function test_seller_can_only_manage_orders_for_products_they_own(): void
    {
        $seller = User::factory()->create(['name' => 'ورشة الطين', 'is_seller' => true]);
        $this->actingAs($seller)->post('/seller/products', [
            'name' => 'صحن أزرق يدوي',
            'category' => 'فخار وخزف',
            'price' => 6500,
            'city' => 'صنعاء القديمة',
            'description' => 'صحن أزرق يدوي من الخزف بتفاصيل واضحة.',
            'image' => UploadedFile::fake()->image('product.jpg'),
            'stock' => 3,
        ])->assertRedirect('/seller/products');
        $product = $seller->products()->firstOrFail();

        $customer = User::factory()->create();
        $address = $this->createAddress($customer);
        $this->actingAs($customer);
        $this->post("/cart/{$product->slug}");
        $this->post('/checkout', [
            'address_id' => $address->id,
            'payment_method' => 'cash_on_delivery',
        ])->assertRedirect();
        $order = $customer->orders()->firstOrFail();

        $this->actingAs($seller)
            ->get("/seller/orders/{$order->reference}")
            ->assertOk()
            ->assertSee($product->name);

        $otherSeller = User::factory()->create(['is_seller' => true]);
        $this->actingAs($otherSeller)
            ->get("/seller/orders/{$order->reference}")
            ->assertNotFound();

        $this->assertSame(2, $product->fresh()->stock);
    }

    // يفحص تقرير المبيعات وحساب الطلبات المكتملة والفترة المختارة.
    public function test_seller_report_uses_completed_demo_orders_and_date_filter(): void
    {
        $customer = User::factory()->create();
        $address = $this->createAddress($customer);
        $this->actingAs($customer);
        $this->post('/cart/blue-rim-plates');
        $this->post('/checkout', [
            'address_id' => $address->id,
            'payment_method' => 'cash_on_delivery',
        ]);
        $reference = Order::query()->firstOrFail()->reference;
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        foreach (['قيد التجهيز', 'جاهز للاستلام من المندوب', 'تم الشحن', 'تم التسليم'] as $status) {
            $this->patch("/seller/orders/{$reference}", ['status' => $status])->assertRedirect();
        }

        $today = now()->toDateString();
        $this->get("/seller/reports?from={$today}&to={$today}")
            ->assertOk()
            ->assertSee('المبيعات المكتملة')
            ->assertSee('8,500')
            ->assertSee('أطباق خزفية بحواف زرقاء');
    }

    // يفحص ظهور حالة الطلب المحدثة للبائع في صفحة العميل.
    public function test_seller_order_status_updates_are_visible_to_the_customer(): void
    {
        $customer = User::factory()->create();
        $address = $this->createAddress($customer);
        $this->actingAs($customer);
        $this->post('/cart/blue-rim-plates');
        $this->post('/checkout', [
            'address_id' => $address->id,
            'payment_method' => 'cash_on_delivery',
        ]);
        $order = Order::query()->firstOrFail();
        $reference = $order->reference;
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->patch("/seller/orders/{$reference}", ['status' => 'قيد التجهيز'])
            ->assertRedirect("/seller/orders/{$reference}");

        $this->assertSame('قيد التجهيز', $order->fresh()->status);
        $this->actingAs($customer);
        $this->get("/account/orders/{$reference}")
            ->assertOk()
            ->assertSee('قيد التجهيز');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->patch("/seller/orders/{$reference}", ['status' => 'تم التسليم'])
            ->assertSessionHasErrors('status');
    }

    private function createAddress(User $user, array $attributes = []): Address
    {
        return $user->addresses()->create([
            'label' => 'المنزل',
            'governorate' => 'أمانة العاصمة',
            'city' => 'صنعاء',
            'district' => 'حدة',
            'landmark' => 'بجوار جامع الرحمن',
            'latitude' => '15.3694',
            'longitude' => '44.191',
            'phone' => '+967 700 000 000',
            'note' => 'الاتصال قبل الوصول',
            'is_default' => true,
            ...$attributes,
        ]);
    }
}
