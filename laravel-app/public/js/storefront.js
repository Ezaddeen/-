// سلوك واجهة المتجر التفاعلي للمفضلة ومعاينة صور المنتجات.
// يربط أزرار المفضلة في بطاقات المنتجات ويحدث حالة حالة الصفحة عند فتحها.
const initializeFavorites = () => {
    const syncFavoritePage = () => {
        const cards = document.querySelectorAll('[data-favorite-card]');
        if (!cards.length) return;
        const emptyState = document.querySelector('.favorites-empty');
        if (emptyState) emptyState.hidden = cards.length > 0;
    };

    document.querySelectorAll('.favorite-toggle').forEach((button) => {
        const product = button.dataset.product;
        const updateButton = (isFavorite) => {
            button.setAttribute('aria-pressed', String(isFavorite));
            button.textContent = isFavorite ? '♥' : '♡';
            button.style.color = isFavorite ? '#ad5941' : '#fff';
            button.setAttribute('aria-label', isFavorite ? 'أزل المنتج من المفضلة' : 'أضف المنتج إلى المفضلة');
        };

        updateButton(button.textContent.trim() === '♥');
    });

    syncFavoritePage();
};

// يعاين صورة المنتج الجديدة ويعرض حالة تحميل أو خطأ أو نجاح واضح للبائع.
const initializeProductImagePreview = () => {
    const input = document.querySelector('[data-product-image-input]');
    const urlInput = document.querySelector('[data-product-image-url]');
    const preview = document.querySelector('[data-product-image-preview]');
    const status = document.querySelector('[data-product-image-status]');
    if (!input || !urlInput || !preview || !status) return;

    const initialImage = preview.getAttribute('src');
    const showUrlPreview = () => {
        const url = urlInput.value.trim();
        if (!url) {
            if (initialImage) {
                preview.src = initialImage;
                preview.hidden = false;
            } else {
                preview.removeAttribute('src');
                preview.hidden = true;
            }
            return;
        }

        if (!url.startsWith('https://')) {
            preview.hidden = true;
            status.textContent = 'استخدم رابط صورة يبدأ بـ HTTPS.';
            return;
        }

        preview.src = url;
        preview.hidden = false;
        status.textContent = 'جارٍ تحميل معاينة الصورة من الرابط.';
    };

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) {
            showUrlPreview();
            return;
        }
        urlInput.value = '';
        if (!file.type.startsWith('image/')) {
            preview.hidden = true;
            status.textContent = 'يرجى اختيار ملف صورة صالح.';
            return;
        }

        const reader = new FileReader();
        reader.addEventListener('load', () => {
            preview.src = String(reader.result);
            preview.hidden = false;
            status.textContent = 'معاينة الصورة المختارة.';
        });
        reader.addEventListener('error', () => {
            preview.hidden = true;
            status.textContent = 'تعذر قراءة الصورة المختارة.';
        });
        reader.readAsDataURL(file);
    });

    urlInput.addEventListener('input', () => {
        if (urlInput.value.trim()) input.value = '';
        showUrlPreview();
    });

    preview.addEventListener('error', () => {
        preview.hidden = true;
        status.textContent = 'تعذر تحميل الصورة. تحقق من الرابط وأنه يشير مباشرةً إلى ملف صورة.';
    });
};

const initializeVisualSearchPreview = () => {
    const input = document.querySelector('#visual-image');
    const preview = document.querySelector('#visual-image-preview');
    if (!input || !preview) return;

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) {
            preview.removeAttribute('src');
            preview.hidden = true;
            return;
        }

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            preview.removeAttribute('src');
            preview.hidden = true;
            return;
        }

        const reader = new FileReader();
        reader.addEventListener('load', () => {
            preview.src = String(reader.result);
            preview.hidden = false;
        });
        reader.addEventListener('error', () => {
            preview.removeAttribute('src');
            preview.hidden = true;
        });
        reader.readAsDataURL(file);
    });
};

const yemenMapCenter = [15.3694, 44.191];
const parseCoordinates = (latitude, longitude) => {
    const lat = Number.parseFloat(latitude);
    const lng = Number.parseFloat(longitude);
    return Number.isFinite(lat) && Number.isFinite(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180
        ? [lat, lng]
        : null;
};

const createLocationMap = (container, coordinates, draggable = false) => {
    const map = window.L.map(container).setView(coordinates, 15);
    window.L.tileLayer('https://tile.openstreetmap.de/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> · <a href="https://www.openstreetmap.de/">Tiles: OpenStreetMap.de</a>',
    }).addTo(map);
    const marker = window.L.marker(coordinates, { draggable }).addTo(map);
    return { map, marker };
};

const initializeLocationPicker = (picker) => {
    if (picker.dataset.locationReady === 'true' || !window.L) return;
    const mapElement = picker.querySelector('[data-location-map]');
    if (!mapElement || mapElement.clientWidth === 0) return;

    const latitude = picker.querySelector('[data-location-latitude]');
    const longitude = picker.querySelector('[data-location-longitude]');
    const status = picker.querySelector('[data-location-status]');
    const selected = parseCoordinates(latitude.value, longitude.value);
    const map = createLocationMap(mapElement, selected || yemenMapCenter, true);
    picker._locationMap = map.map;
    picker.dataset.locationReady = 'true';

    const updateSelection = (coordinates) => {
        latitude.value = coordinates[0].toFixed(7);
        longitude.value = coordinates[1].toFixed(7);
        picker.dataset.latitude = latitude.value;
        picker.dataset.longitude = longitude.value;
        status.textContent = `تم تحديد الموقع: ${latitude.value}, ${longitude.value}`;
    };

    if (selected) {
        status.textContent = `الموقع المحفوظ: ${selected[0]}, ${selected[1]}`;
    }

    map.map.on('click', (event) => {
        map.marker.setLatLng(event.latlng);
        updateSelection([event.latlng.lat, event.latlng.lng]);
    });
    map.marker.on('dragend', () => {
        const point = map.marker.getLatLng();
        updateSelection([point.lat, point.lng]);
    });

    const locateButton = picker.querySelector('[data-location-current]');
    locateButton?.addEventListener('click', () => {
        if (!navigator.geolocation) {
            status.textContent = 'تحديد الموقع الحالي غير مدعوم في هذا المتصفح.';
            return;
        }
        status.textContent = 'جار تحديد موقعك...';
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const point = [position.coords.latitude, position.coords.longitude];
                map.map.setView(point, 17);
                map.marker.setLatLng(point);
                updateSelection(point);
            },
            () => {
                status.textContent = 'تعذر تحديد موقعك. تحقق من إذن الموقع أو حدد النقطة يدويًا على الخريطة.';
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 },
        );
    });

    picker.closest('form')?.addEventListener('submit', (event) => {
        if (!latitude.value || !longitude.value) {
            event.preventDefault();
            status.textContent = 'حدد موقعك على الخريطة قبل حفظ العنوان.';
            map.map.invalidateSize();
            mapElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
};

const initializeLocationMaps = () => {
    if (!window.L) {
        document.querySelectorAll('[data-location-status]').forEach((status) => {
            status.textContent = 'تعذر تحميل الخريطة. تحقق من اتصال الإنترنت ثم أعد تحميل الصفحة.';
        });
        document.querySelectorAll('[data-location-preview-status]').forEach((status) => {
            status.textContent = 'تعذر تحميل الخريطة. تحقق من اتصال الإنترنت ثم أعد تحميل الصفحة.';
        });
        return;
    }

    document.querySelectorAll('[data-location-picker]').forEach((picker) => {
        initializeLocationPicker(picker);
        const details = picker.closest('details');
        details?.addEventListener('toggle', () => {
            if (details.open) {
                initializeLocationPicker(picker);
                window.setTimeout(() => {
                    if (picker._locationMap) picker._locationMap.invalidateSize();
                }, 0);
            }
        });
    });

    document.querySelectorAll('[data-location-viewer]').forEach((viewer) => {
        const coordinates = parseCoordinates(viewer.dataset.latitude, viewer.dataset.longitude);
        if (!coordinates) return;
        createLocationMap(viewer, coordinates);
    });

    const preview = document.querySelector('[data-location-preview]');
    if (preview) {
        const mapElement = preview.querySelector('[data-location-map]');
        const status = preview.querySelector('[data-location-preview-status]');
        const updatePreview = () => {
            const selectedAddress = document.querySelector('input[name="address_id"]:checked')?.closest('[data-address-latitude]');
            const coordinates = selectedAddress
                ? parseCoordinates(selectedAddress.dataset.addressLatitude, selectedAddress.dataset.addressLongitude)
                : null;
            if (!coordinates) {
                mapElement.hidden = true;
                status.textContent = 'هذا العنوان لا يحتوي موقعًا محددًا. عدّل العنوان وحدد موقع التوصيل على الخريطة.';
                return;
            }

            mapElement.hidden = false;
            status.textContent = `سيتم التوصيل إلى النقطة المحددة (${coordinates[0]}, ${coordinates[1]}).`;
            if (!preview._locationMap) {
                preview._locationMap = createLocationMap(mapElement, coordinates);
            } else {
                preview._locationMap.map.setView(coordinates, 16);
                preview._locationMap.marker.setLatLng(coordinates);
            }
        };
        document.querySelectorAll('input[name="address_id"]').forEach((radio) => {
            radio.addEventListener('change', updatePreview);
        });
        updatePreview();
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initializeFavorites();
        initializeProductImagePreview();
        initializeVisualSearchPreview();
        initializeLocationMaps();
    }, { once: true });
} else {
    initializeFavorites();
    initializeProductImagePreview();
    initializeVisualSearchPreview();
    initializeLocationMaps();
}