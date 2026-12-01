<?php

namespace App\Http\Controllers;

// يدير طلبات إنشاء متاجر متعددة للحساب الواحد ومراجعتها من الإدارة.

use App\Models\SellerApplication;
use App\Support\SanaaLocations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SellerApplicationController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_seller) {
            return redirect()->route('seller.dashboard');
        }

        $application = $request->user()->sellerApplications()
            ->whereIn('status', ['pending', 'rejected'])
            ->latest('id')
            ->first();

        return view('seller-applications.show', [
            'application' => $application,
            'additionalStore' => false,
            'governorates' => $this->governorates(),
        ]);
    }

    public function createAdditional(Request $request): View|RedirectResponse
    {
        if ($request->user()->sellerApplications()->where('status', 'pending')->exists()) {
            return redirect()->route('seller.dashboard')->with('status', 'لديك طلب متجر قيد المراجعة بالفعل.');
        }

        return view('seller-applications.show', [
            'application' => null,
            'additionalStore' => true,
            'governorates' => $this->governorates(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->is_seller) {
            return redirect()->route('seller.dashboard');
        }

        $rejectedApplication = $request->user()->sellerApplications()
            ->where('status', 'rejected')
            ->latest('id')
            ->first();
        $validated = $this->validateApplication($request, $rejectedApplication?->id);

        DB::transaction(function () use ($request, $validated, $rejectedApplication): void {
            $user = $request->user()->newQuery()->lockForUpdate()->findOrFail($request->user()->id);
            if ($user->is_seller || $user->sellerApplications()->where('status', 'approved')->exists()) {
                throw ValidationException::withMessages([
                    'application' => 'حسابك لديه متجر معتمد. أضف متجرًا آخر من مساحة البائع.',
                ]);
            }

            if ($user->sellerApplications()->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages([
                    'application' => 'طلبك قيد المراجعة بالفعل.',
                ]);
            }

            $attributes = $this->applicationAttributes($validated, $user->id, $rejectedApplication?->id);
            if ($rejectedApplication !== null) {
                $rejectedApplication->update($attributes);
            } else {
                $user->sellerApplications()->create($attributes);
            }
        });

        return redirect()->route('seller-application.show')
            ->with('status', 'تم إرسال طلبك. سنراجعه ونعلمك بالنتيجة.');
    }

    public function storeAdditional(Request $request): RedirectResponse
    {
        abort_unless($request->user()->is_seller, 403);
        $validated = $this->validateApplication($request);

        DB::transaction(function () use ($request, $validated): void {
            $user = $request->user()->newQuery()->lockForUpdate()->findOrFail($request->user()->id);
            abort_unless($user->is_seller, 403);

            if ($user->sellerApplications()->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages([
                    'application' => 'لديك طلب متجر قيد المراجعة بالفعل.',
                ]);
            }

            $user->sellerApplications()->create(
                $this->applicationAttributes($validated, $user->id),
            );
        });

        return redirect()->route('seller.dashboard')
            ->with('status', 'تم إرسال طلب المتجر الجديد للمراجعة.');
    }

    private function validateApplication(Request $request, ?int $ignoreId = null): array
    {
        $slugRules = ['nullable', 'string', 'min:3', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'];
        $uniqueSlug = Rule::unique('seller_applications', 'store_slug');
        if ($ignoreId !== null) {
            $uniqueSlug->ignore($ignoreId);
        }
        $slugRules[] = $uniqueSlug;

        return $request->validate([
            'shop_name' => ['required', 'string', 'min:2', 'max:100'],
            'store_slug' => $slugRules,
            'craft' => ['required', 'string', 'max:100'],
            'governorate' => ['required', 'string', 'in:'.implode(',', $this->governorates())],
            'city' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'about' => ['required', 'string', 'min:20', 'max:1000'],
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^[0-9+()\-\s]+$/'],
            'logo_url' => ['nullable', 'url', 'max:500'],
            'banner_url' => ['nullable', 'url', 'max:500'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);
    }

    private function applicationAttributes(array $validated, int $userId, ?int $ignoreId = null): array
    {
        $baseSlug = ($validated['store_slug'] ?? null) ?: Str::slug($validated['shop_name']);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'store-'.$userId;
        $storeSlug = $baseSlug;
        $suffix = 1;

        while (SellerApplication::query()
            ->where('store_slug', $storeSlug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '<>', $ignoreId))
            ->exists()) {
            $storeSlug = $baseSlug.'-'.$userId.'-'.$suffix++;
        }

        return [
            ...$validated,
            'store_slug' => $storeSlug,
            'status' => 'pending',
            'review_note' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ];
    }

    private function governorates(): array
    {
        return SanaaLocations::governorates();
    }
}
