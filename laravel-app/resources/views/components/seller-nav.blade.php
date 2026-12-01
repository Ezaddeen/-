@php($sellerStores = auth()->user()->sellerApplications()->where('status', 'approved')->orderBy('shop_name')->get())
@php($hasPendingStore = auth()->user()->sellerApplications()->where('status', 'pending')->exists())
@if ($sellerStores->isNotEmpty())
    <form class="seller-store-switcher" action="{{ route('seller.stores.select') }}" method="POST">
        @csrf
        <label for="active-seller-store">المتجر الحالي</label>
        <select id="active-seller-store" name="store_id">
            @foreach ($sellerStores as $store)
                <option value="{{ $store->id }}" @selected((string) session('active_seller_store_id', $sellerStores->first()->id) === (string) $store->id)>{{ $store->shop_name }}</option>
            @endforeach
        </select>
        <button class="button button-dark" type="submit">تبديل المتجر</button>
    </form>
@endif
<nav class="seller-nav" aria-label="إدارة المتجر">
    <a class="{{ request()->routeIs('seller.dashboard') ? 'active' : '' }}" href="{{ route('seller.dashboard') }}"><span>▦</span> نظرة عامة</a>
    <a class="{{ request()->routeIs('seller.products.*') ? 'active' : '' }}" href="{{ route('seller.products.index') }}"><span>◇</span> منتجاتي</a>
    <a class="{{ request()->routeIs('seller.orders.*') ? 'active' : '' }}" href="{{ route('seller.orders.index') }}"><span>↻</span> الطلبات</a>
    <a class="{{ request()->routeIs('seller.inventory') ? 'active' : '' }}" href="{{ route('seller.inventory') }}"><span>▤</span> المخزون</a>
    <a class="{{ request()->routeIs('seller.reports') ? 'active' : '' }}" href="{{ route('seller.reports') }}"><span>▥</span> التقارير</a>
    <a class="{{ request()->routeIs('seller.profile') ? 'active' : '' }}" href="{{ route('seller.profile') }}"><span>◉</span> ملف المشروع</a>
    <a href="{{ route('home') }}"><span>←</span> العودة إلى السوق</a>
</nav>
@if (!$hasPendingStore)
    <a class="seller-add-store" href="{{ route('seller.stores.create') }}">＋ إضافة متجر آخر</a>
@else
    <p class="seller-pending-store">طلب متجر جديد قيد المراجعة.</p>
@endif
{{-- تنقل جانبي مشترك لمساحة البائع والمنتجات والمخزون والطلبات والتقارير والملف. --}}