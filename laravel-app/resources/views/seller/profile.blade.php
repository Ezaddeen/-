@extends('layouts.storefront')
{{-- يحرر البائع بيانات المتجر المعتمد وموقعه الدقيق. --}}

@section('title', 'ملف المشروع | بصمة الحرفيين')

@section('content')
<section class="seller-heading shell"><div><span class="eyebrow">هوية متجرك</span><h1>ملف <em>المشروع</em></h1><p>عرّف العملاء بالحرفة والمنطقة التي تأتي منها منتجاتك.</p></div><a class="quiet-link" href="{{ route('artisans.show', $profile['store_slug'] ?? 'seller-'.auth()->id()) }}" target="_blank">معاينة صفحة المتجر <span>↗</span></a></section>
<section class="seller-layout shell"><aside>@include('components.seller-nav')</aside><div class="seller-main"><div class="seller-form-panel">
    <form class="seller-form" action="{{ route('seller.profile.update') }}" method="POST">@csrf @method('PUT')
        <div class="seller-form-grid">
            <div class="seller-field seller-field-wide"><label for="name">اسم المشروع</label><input id="name" name="name" value="{{ old('name', $profile['name']) }}" required maxlength="100">@error('name')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="seller-field"><label for="craft">الحرفة أو النشاط</label><input id="craft" name="craft" value="{{ old('craft', $profile['craft']) }}" required maxlength="100">@error('craft')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="seller-field"><label for="phone">رقم التواصل</label><input id="phone" name="phone" value="{{ old('phone', $profile['phone']) }}" inputmode="tel" required>@error('phone')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="seller-field"><label for="governorate">المحافظة</label><select id="governorate" name="governorate" required>@foreach (\App\Support\SanaaLocations::governorates() as $governorate)<option value="{{ $governorate }}" @selected(old('governorate', $profile['governorate']) === $governorate)>{{ $governorate }}</option>@endforeach</select>@error('governorate')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="seller-field"><label for="city">المديرية</label><select id="city" name="city" required>@foreach (array_unique(array_merge(\App\Support\SanaaLocations::districts('أمانة العاصمة'), \App\Support\SanaaLocations::districts('محافظة صنعاء'))) as $district)<option value="{{ $district }}" @selected(old('city', $profile['city']) === $district)>{{ $district }}</option>@endforeach</select>@error('city')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="seller-field seller-field-wide"><div class="location-picker" data-location-picker data-latitude="{{ old('latitude', $profile['latitude'] ?? '') }}" data-longitude="{{ old('longitude', $profile['longitude'] ?? '') }}"><div class="location-picker-heading"><strong>موقع متجرك الدقيق</strong><button class="quiet-link" type="button" data-location-current>استخدم موقعي الحالي</button></div><p class="location-status" data-location-status role="status">انقر على الخريطة لتحديد الموقع أو اسحب الدبوس.</p><div class="location-map" data-location-map></div><input type="hidden" name="latitude" value="{{ old('latitude', $profile['latitude'] ?? '') }}" data-location-latitude>@error('latitude')<small class="field-error">{{ $message }}</small>@enderror<input type="hidden" name="longitude" value="{{ old('longitude', $profile['longitude'] ?? '') }}" data-location-longitude>@error('longitude')<small class="field-error">{{ $message }}</small>@enderror</div></div>
            <div class="seller-field seller-field-wide"><label for="about">نبذة عن المشروع</label><textarea id="about" name="about" rows="5" minlength="20" maxlength="600" required>{{ old('about', $profile['about']) }}</textarea>@error('about')<small class="field-error">{{ $message }}</small>@enderror</div>
        </div>
        <div class="seller-form-actions"><button class="button button-dark" type="submit">حفظ بيانات المشروع</button></div>
    </form>
</div></div></section>
@endsection
