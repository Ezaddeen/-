@extends('layouts.storefront')
{{-- يعرض كتالوج المنتجات مع البحث والتصنيف والترتيب وحالة النتائج. --}}

@section('title', 'المنتجات | بصمة الحرفيين')

@section('content')
<section class="page-intro shell"><span class="eyebrow">سوق الحرفة اليمنية</span><h1>قطع من <em>أيدي اليمن</em></h1><p>كل منتج هنا صُنع بعناية، وكل صانع له حكاية تستحق أن تُعرف.</p></section>
<section class="shell image-search-panel" id="image-search">
    <div class="image-search-copy"><span class="eyebrow">بحث بصري وذكاء اصطناعي</span><h2>ابحث بالصورة</h2><p>ارفع صورة ليقارن Gemini محتواها ببيانات المنتجات. عند عدم إعداد مفتاح Gemini، يستخدم التطبيق CLIP المحلي إن توفر.</p></div>
    <form class="image-search-form" action="{{ route('products.search-image') }}" method="POST" enctype="multipart/form-data">@csrf
        <img id="visual-image-preview" class="image-search-preview" alt="معاينة الصورة المرفوعة" hidden>
        <label class="image-search-upload" for="visual-image"><span>＋</span><strong>اختر صورة من الجهاز</strong><small>JPG أو PNG أو WEBP حتى 10MB</small></label>
        <input id="visual-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required>
        @error('image')<small class="field-error">{{ $message }}</small>@enderror
        @if (!empty($imageSearchError))<small class="field-error">{{ $imageSearchError }}</small>@endif
        @if (!empty($imageSearchNotice))<small class="field-error">{{ $imageSearchNotice }}</small>@endif
        <button class="button button-dark" type="submit">ابحث بالصورة <span>⌕</span></button>
    </form>
</section>
<section class="shell catalog-layout">
    <aside class="catalog-filter"><h2>تصفّح حسب الحرفة</h2><a class="filter-link {{ $selectedCategory === '' ? 'active' : '' }}" href="{{ route('products.index') }}">كل المنتجات <span>{{ count($products) }}</span></a>@foreach ($categories as $category)<a class="filter-link {{ $selectedCategory === $category['name'] ? 'active' : '' }}" href="{{ route('products.index', ['category' => $category['name']]) }}">{{ $category['name'] }}</a>@endforeach<div class="filter-note"><span>⌖</span><p>نعرض منتجات من مناطق مختلفة في اليمن.</p></div></aside>
    <div class="catalog-results"><div class="catalog-toolbar"><span>{{ count($products) }} منتجات {{ $query ? 'لـ «'.$query.'»' : '' }}</span><form action="{{ route('products.index') }}" method="GET"><label for="sort">ترتيب:</label><select id="sort" name="sort" onchange="this.form.submit()"><option value="featured" @selected($sort === 'featured')>مختارة لكم</option><option value="price" @selected($sort === 'price')>السعر: الأقل أولًا</option></select>@if ($selectedCategory)<input type="hidden" name="category" value="{{ $selectedCategory }}">@endif @if ($query)<input type="hidden" name="q" value="{{ $query }}">@endif</form></div>
        @if (count($products))<div class="product-grid catalog-grid">@foreach ($products as $product) @include('components.product-card', ['product' => $product]) @endforeach</div>@else<div class="empty-state"><span>⌕</span><h2>لم نعثر على منتجات مطابقة</h2><p>جرّب كلمة بحث أخرى أو تصفح كل الحرف.</p><a class="button button-dark" href="{{ route('products.index') }}">عرض كل المنتجات</a></div>@endif
    </div>
</section>
@endsection