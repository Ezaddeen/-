<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\SellerApplication;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class YemeniDemoStoresSeeder extends Seeder
{
    public function run(): void
    {
        $stores = [
            ['slug' => 'janabi-al-yaman', 'name' => 'متجر الجنابي اليمنية', 'craft' => 'جنابي وسيوف تراثية', 'city' => 'صنعاء', 'governorate' => 'أمانة العاصمة', 'lat' => 15.3694, 'lon' => 44.1910, 'category' => 'إكسسوارات تراثية', 'image' => '/images/demo/stores/janabi.jpg', 'products' => [
                ['جنبية يمنية أصيلة', 'جنبية تقليدية بتصميم يمني أصيل مع حزام تقليدي', 45000, [
                    'path' => '/images/demo/products/yemeni-jambiya.jpg',
                    'source_url' => 'https://commons.wikimedia.org/w/index.php?curid=1450674',
                    'attribution' => 'Jambiya Vendor Taizz Yemen by Jialiang Gao',
                    'license' => 'CC BY-SA 3.0',
                    'license_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
                ]],
                ['جنبية فضية مزخرفة', 'جنبية ذات زخارف فضية تقليدية وتصميم تراثي', 85000],
                ['جنبية بمقبض خشبي', 'جنبية ذات مقبض خشبي بتصميم تقليدي بسيط', 30000],
                ['حزام جنبية مطرز', 'حزام جلدي مزخرف ومطرز بطابع تراثي', 15000],
                ['جنبية تراثية مزخرفة', 'تصميم تراثي مزخرف مستوحى من الزخارف اليمنية التقليدية', 60000],
            ]],
            ['slug' => 'bakhoor-al-yaman', 'name' => 'دكان البخور اليمني', 'craft' => 'بخور وعطور', 'city' => 'عدن', 'governorate' => 'عدن', 'lat' => 12.7855, 'lon' => 45.0187, 'category' => 'بخور وعطور', 'image' => '/images/demo/stores/bakhoor.jpg', 'products' => [
                ['بخور يمني فاخر', 'بخور بخلطة عطرية مميزة برائحة شرقية دافئة', 8000],
                ['بخور عدني', 'بخور تقليدي برائحة عطرية مميزة مناسب للمناسبات', 5000],
                ['بخور الصندل', 'بخور برائحة الصندل العطرية الهادئة', 7500],
                ['معمول العود', 'معمول عطري ممزوج بالعود، مناسب لتعطير المنازل', 10000],
                ['بخور المسك', 'خلطة بخور برائحة المسك بطابع عطري لطيف', 6000],
            ]],
            ['slug' => 'fadda-yamani', 'name' => 'فضة الأصالة اليمنية', 'craft' => 'فضيات وحلي', 'city' => 'يافع', 'governorate' => 'لحج', 'lat' => 13.6856, 'lon' => 45.2136, 'category' => 'فضيات وحلي', 'image' => '/images/demo/stores/silver.jpg', 'products' => [
                ['خاتم فضة يمني', 'خاتم فضي بتصميم تقليدي وزخارف بسيطة', 25000],
                ['قلادة فضية', 'قلادة فضية يدوية بطابع تراثي', 35000],
                ['سوار فضة', 'سوار فضي مزخرف مناسب للزينة اليومية', 28000],
                ['حلق فضي', 'حلق فضي بتصميم أنيق مستوحى من التراث', 18000],
                ['خلخال فضي', 'خلخال فضي بتفاصيل وزخارف تقليدية', 22000],
            ]],
            ['slug' => 'marayat-sanaani', 'name' => 'مرايات صنعاء التراثية', 'craft' => 'مرايات وزينة يدوية', 'city' => 'صنعاء القديمة', 'governorate' => 'أمانة العاصمة', 'lat' => 15.3536, 'lon' => 44.2056, 'category' => 'منتجات موسمية', 'image' => '/images/demo/stores/mirror.jpg', 'products' => [
                ['مريّة تراثية صغيرة', 'مرآة صغيرة بإطار زخرفي مستوحى من الزينة الصنعانية', 12000],
                ['مريّة مزخرفة', 'مرآة يدوية بإطار مزخرف وألوان متناسقة', 18000],
                ['مريّة دائرية', 'مرآة دائرية بإطار مصنوع يدويًا', 10000],
                ['مريّة بإطار مطرز', 'مرآة مزينة بإطار ذي تفاصيل تطريز يدوي', 15000],
                ['مريّة هدية', 'مرآة صغيرة مزخرفة ومجهزة للتقديم كهدية', 20000],
            ]],
            ['slug' => 'qamariya-yaman', 'name' => 'القمرية اليمنية', 'craft' => 'زجاج ونوافذ تراثية', 'city' => 'صنعاء', 'governorate' => 'أمانة العاصمة', 'lat' => 15.3588, 'lon' => 44.2242, 'category' => 'منتجات موسمية', 'image' => '/images/demo/stores/qamariya.jpg', 'products' => [
                ['قمرية صغيرة', 'قطعة زخرفية مستوحاة من القمريات اليمنية', 20000],
                ['قمرية متعددة الألوان', 'قمرية بزجاج ملون ونقوش تراثية', 35000, [
                    'path' => '/images/demo/products/sanaa-qamariya.jpg',
                    'source_url' => 'https://commons.wikimedia.org/w/index.php?curid=33167649',
                    'attribution' => "Sana'a, Yemen by Rod Waddington",
                    'license' => 'CC BY-SA 2.0',
                    'license_url' => 'https://creativecommons.org/licenses/by-sa/2.0/',
                ]],
                ['قمرية جدارية', 'قطعة جدارية زخرفية مستوحاة من العمارة اليمنية', 28000],
                ['قمرية بإطار خشبي', 'قمرية ذات إطار بتصميم تقليدي', 40000],
                ['قمرية هدية', 'قطعة قمرية صغيرة مزخرفة مناسبة للهدية', 18000],
            ]],
            ['slug' => 'khous-tihama', 'name' => 'خوص تهامة', 'craft' => 'خوص وحصائر', 'city' => 'الحديدة', 'governorate' => 'الحديدة', 'lat' => 14.7979, 'lon' => 42.9540, 'category' => 'سلال وخوص', 'image' => '/images/demo/stores/wicker.jpg', 'products' => [
                ['سلة خوص', 'سلة يدوية من الخوص للاستخدام المنزلي', 5000],
                ['حصيرة خوص', 'حصيرة يدوية بتصميم تقليدي', 8000],
                ['طبق خوص', 'طبق مزخرف من الخوص لتقديم أو حفظ الأشياء', 3500],
                ['حافظة خوص', 'حافظة صغيرة من الخوص للاستخدام اليومي', 4500],
                ['سلة تخزين كبيرة', 'سلة خوص كبيرة للتخزين المنزلي', 9000],
            ]],
            ['slug' => 'fakhkhariyat-yaman', 'name' => 'فخاريات الجند', 'craft' => 'فخار وخزف', 'city' => 'تعز', 'governorate' => 'تعز', 'lat' => 13.5789, 'lon' => 44.0219, 'category' => 'فخار وخزف', 'image' => '/images/demo/stores/pottery.jpg', 'products' => [
                ['جرة فخارية', 'جرة مصنوعة يدويًا من الطين بتصميم تقليدي', 7000],
                ['مزهرية فخارية', 'مزهرية فخارية مزخرفة للديكور', 6000],
                ['وعاء فخاري', 'وعاء فخاري للاستخدام المنزلي', 4000],
                ['طقم أكواب فخارية', 'أكواب فخارية بتصميم يدوي', 8000],
                ['مبخرة فخارية', 'مبخرة فخارية مزخرفة', 5000],
            ]],
            ['slug' => 'aqeeq-yamani', 'name' => 'عقيق اليمن', 'craft' => 'عقيق وأحجار كريمة', 'city' => 'صنعاء', 'governorate' => 'أمانة العاصمة', 'lat' => 15.3694, 'lon' => 44.1910, 'category' => 'فضيات وحلي', 'image' => '/images/demo/stores/agate.jpg', 'products' => [
                ['خاتم عقيق أحمر', 'خاتم بحجر عقيق أحمر بتصميم تقليدي', 35000],
                ['خاتم عقيق كبدي', 'خاتم بحجر عقيق ذي لون كبدي', 30000],
                ['خاتم عقيق مصور', 'خاتم عقيق بنقشة أو صورة زخرفية', 45000],
                ['حجر عقيق خام', 'حجر عقيق خام مناسب للعرض أو الاستخدام الحرفي', 20000],
                ['قلادة عقيق', 'قلادة مزينة بحجر عقيق يمني', 25000],
            ]],
            ['slug' => 'khiyoot-yaman', 'name' => 'خيوط التراث اليمني', 'craft' => 'تطريز يدوي', 'city' => 'إب', 'governorate' => 'إب', 'lat' => 13.9666, 'lon' => 44.1833, 'category' => 'نسيج وتطريز', 'image' => '/images/demo/stores/embroidery.jpg', 'products' => [
                ['ثوب مطرز', 'ثوب بتفاصيل تطريز يدوي تقليدي', 45000],
                ['شال مطرز', 'شال مزين بتطريز يدوي', 15000],
                ['مخدة مطرزة', 'غطاء وسادة بتطريز زخرفي', 10000],
                ['منديل مطرز', 'منديل بتفاصيل تطريز يدوي', 5000],
                ['قطعة تطريز جدارية', 'قطعة قماش مطرزة للزينة المنزلية', 12000],
            ]],
            ['slug' => 'sundooq-al-khashab', 'name' => 'حقائب ورقادة', 'craft' => 'حقائب وأعمال يدوية', 'city' => 'المكلا', 'governorate' => 'حضرموت', 'lat' => 14.5404, 'lon' => 49.1265, 'category' => 'حقائب يدوية', 'image' => '/images/demo/stores/bags.jpg', 'products' => [
                ['حقيبة خوص', 'حقيبة يد مصنوعة من الخوص بتصميم عملي', 12000],
                ['حقيبة مطرزة', 'حقيبة يد مزينة بتطريز يدوي', 18000],
                ['حقيبة قماشية', 'حقيبة قماشية يدوية للاستخدام اليومي', 8000],
                ['حقيبة صغيرة للهدايا', 'حقيبة صغيرة مصنوعة يدويًا', 6000],
                ['حقيبة تراثية', 'حقيبة مستوحاة من الزخارف اليمنية', 20000],
            ]],
            ['slug' => 'halawiyat-yaman', 'name' => 'حلويات البيت اليمني', 'craft' => 'حلويات ومواد غذائية يدوية', 'city' => 'تعز', 'governorate' => 'تعز', 'lat' => 13.5789, 'lon' => 44.0219, 'category' => 'حلويات يمنية', 'image' => '/images/demo/stores/sweets.jpg', 'products' => [
                ['بنت الصحن', 'حلوى يمنية تقليدية بطبقات رقيقة', 8000, [
                    'path' => '/images/demo/products/bint-al-sahn.png',
                    'source_url' => 'https://commons.wikimedia.org/w/index.php?curid=32639745',
                    'attribution' => 'Bint al Sahn by Rukn950',
                    'license' => 'CC BY-SA 3.0',
                    'license_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
                ]],
                ['معصوب', 'طبق معصوب يمني من الخبز والموز، يقدم مع العسل والقشطة حسب الرغبة', 5000],
                ['كعك يمني', 'كعك منزلي بطابع تقليدي', 4000],
                ['بسكويت منزلي', 'بسكويت مصنوع منزليًا بنكهات متنوعة', 3500],
                ['حلوى السمسم', 'حلوى منزلية بالسمسم', 4500],
            ]],
            ['slug' => 'furn-al-yaman', 'name' => 'مخبز تراثنا', 'craft' => 'مخبوزات يمنية', 'city' => 'ذمار', 'governorate' => 'ذمار', 'lat' => 14.5428, 'lon' => 44.4051, 'category' => 'حلويات يمنية', 'image' => '/images/demo/stores/bakery.jpg', 'products' => [
                ['خبز ملوج', 'خبز يمني تقليدي طازج', 1500],
                ['خبز طاوة', 'خبز منزلي تقليدي', 1000],
                ['روتي يمني', 'خبز مناسب للفطور والوجبات', 1500],
                ['قرص مخبوز', 'قرص خبز دائري مخبوز يقدم مع الشاي أو الوجبات', 2000],
                ['فطائر منزلية', 'فطائر مخبوزة بحشوات متنوعة', 3000],
            ]],
            ['slug' => 'jildiyat-sanaani', 'name' => 'صنعة الجلد اليمني', 'craft' => 'منتجات جلدية', 'city' => 'صنعاء', 'governorate' => 'أمانة العاصمة', 'lat' => 15.3694, 'lon' => 44.1910, 'category' => 'منتجات جلدية', 'image' => '/images/demo/stores/leather.jpg', 'products' => [
                ['محفظة جلدية', 'محفظة يدوية من الجلد', 10000],
                ['حزام جلدي', 'حزام جلد بتصميم عملي', 8000],
                ['حقيبة جلدية', 'حقيبة يد أو كتف جلدية', 25000],
                ['جراب جلدي', 'جراب صغير من الجلد لحفظ الأغراض', 6000],
                ['ميدالية جلدية', 'ميدالية مفاتيح جلدية يدوية', 3000],
            ]],
            ['slug' => 'naseej-yamani', 'name' => 'بيت النسيج اليمني', 'craft' => 'نسيج وتطريز', 'city' => 'حضرموت', 'governorate' => 'حضرموت', 'lat' => 15.9375, 'lon' => 49.3643, 'category' => 'نسيج وتطريز', 'image' => '/images/demo/stores/weaving.jpg', 'products' => [
                ['شال منسوج', 'شال منسوج يدويًا بألوان تقليدية', 12000],
                ['قطعة قماش يدوية', 'قطعة نسيج يدوية متعددة الاستخدام', 15000],
                ['غطاء منسوج', 'غطاء صغير من النسيج اليدوي', 20000],
                ['نسيج زخرفي', 'قطعة نسيج للزينة المنزلية', 10000],
                ['حزام منسوج', 'حزام منسوج يدويًا', 7000],
            ]],
            ['slug' => 'nahas-yamani', 'name' => 'النحاس اليمني', 'craft' => 'أعمال نحاسية', 'city' => 'صنعاء', 'governorate' => 'أمانة العاصمة', 'lat' => 15.3694, 'lon' => 44.1910, 'category' => 'نحاس وأعمال معدنية', 'image' => '/images/demo/stores/copper.jpg', 'products' => [
                ['صينية نحاسية', 'صينية نحاسية مزخرفة', 18000],
                ['إبريق نحاسي', 'إبريق نحاسي بتصميم تقليدي', 25000],
                ['كأس نحاسي', 'كأس نحاسي مصنوع يدويًا', 6000],
                ['مبخرة نحاسية', 'مبخرة نحاسية مزخرفة', 15000],
                ['علبة نحاسية', 'علبة صغيرة لحفظ الأشياء', 10000],
            ]],
            ['slug' => 'ekssoarat-yaman', 'name' => 'إكسسوارات الحرف', 'craft' => 'إكسسوارات يدويّة', 'city' => 'عدن', 'governorate' => 'عدن', 'lat' => 12.7855, 'lon' => 45.0187, 'category' => 'إكسسوارات تراثية', 'image' => '/images/demo/stores/accessories.jpg', 'products' => [
                ['سوار خرز', 'سوار مصنوع من الخرز بألوان متنوعة', 3000],
                ['قلادة يدوية', 'قلادة مزينة بعناصر يدوية', 5000],
                ['أقراط خرز', 'أقراط مصنوعة من الخرز', 4000],
                ['مشبك شعر مزخرف', 'مشبك شعر مزين يدويًا', 2500],
                ['طقم إكسسوارات', 'مجموعة إكسسوارات يدوية متناسقة', 8000],
            ]],
            ['slug' => 'sajada-yamani', 'name' => 'سجاد اليافعي', 'craft' => 'سجاد وبسط يدوية', 'city' => 'لحج', 'governorate' => 'لحج', 'lat' => 13.0567, 'lon' => 44.8828, 'category' => 'سجاد وبسط', 'image' => '/images/demo/stores/rugs.jpg', 'products' => [
                ['بساط صغير', 'بساط يدوي صغير بألوان تراثية', 15000],
                ['سجادة يدوية', 'سجادة مصنوعة يدويًا بتصميم تقليدي', 35000],
                ['مفرش أرضي', 'مفرش أرضي منسوج', 20000],
                ['بساط ملون', 'بساط يدوي بألوان وزخارف متنوعة', 18000],
                ['قطعة سجادة زخرفية', 'قطعة صغيرة للزينة أو الاستخدام المنزلي', 10000],
            ]],
            ['slug' => 'hadiya-turath', 'name' => 'هدايا اليمن التراثية', 'craft' => 'هدايا تذكارية', 'city' => 'حضرموت', 'governorate' => 'حضرموت', 'lat' => 15.9375, 'lon' => 49.3643, 'category' => 'هدايا تراثية', 'image' => '/images/demo/stores/gifts.jpg', 'products' => [
                ['مجسم تراثي', 'مجسم صغير مستوحى من التراث اليمني', 8000],
                ['لوحة زخرفية', 'لوحة يدوية بزخارف يمنية', 12000],
                ['علبة هدايا مزخرفة', 'علبة مزينة يدويًا لتقديم الهدايا', 5000],
                ['تذكار صنعاء', 'قطعة تذكارية مستوحاة من مدينة صنعاء', 10000],
                ['طقم هدية يدوي', 'مجموعة قطع يدوية بتغليف هدية', 15000],
            ]],
        ];

        foreach ($stores as $index => $store) {
            $governorate = $index % 2 === 0 ? 'أمانة العاصمة' : 'محافظة صنعاء';
            $district = $index % 2 === 0
                ? ['معين', 'الثورة', 'السبعين', 'الصافية', 'الوحدة', 'شعوب'][$index % 6]
                : ['بني الحارث', 'سنحان وبني بهلول', 'صعفان', 'أرحب', 'خولان', 'بني مطر'][$index % 6];
            $email = 'demo'.($index + 1).'@basmat-anamil.local';
            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $store['name'],
                    'password' => Hash::make('Demo12345!'),
                    'is_seller' => true,
                    'is_admin' => false,
                    'email_verified_at' => now(),
                ],
            );

            $application = SellerApplication::query()->updateOrCreate(
                ['store_slug' => $store['slug']],
                [
                    'user_id' => $user->id,
                    'shop_name' => $store['name'],
                    'craft' => $store['craft'],
                    'governorate' => $governorate,
                    'city' => $district,
                    'latitude' => $store['lat'],
                    'longitude' => $store['lon'],
                    'about' => 'متجر حرفي تجريبي متخصص في '.$store['craft'].'، يقدم منتجات يمنية مرتبطة بالأصالة والحرفة اليدوية.',
                    'phone' => '+967 700 000 '.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'status' => 'approved',
                    'review_note' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => now(),
                ],
            );

            foreach ($store['products'] as $productIndex => $productData) {
                [$name, $description, $price] = $productData;
                $licensedImage = $productData[3] ?? null;
                $slug = str($name)->slug()->toString();
                $slug = $slug.'-'.$store['slug'];
                if ($licensedImage === null) {
                    $this->createProductIllustration($slug, $name, $store['name']);
                }
                Product::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'seller_user_id' => $user->id,
                        'seller_application_id' => $application->id,
                        'name' => $name,
                        'category' => $store['category'],
                        'price' => $price,
                        'city' => $district,
                        'artisan' => $store['name'],
                        'artisan_slug' => $store['slug'],
                        'rating' => 'جديد',
                        'image' => $licensedImage['path'] ?? '/images/demo/products/'.$slug.'.svg',
                        'image_source_url' => $licensedImage['source_url'] ?? null,
                        'image_attribution' => $licensedImage['attribution'] ?? null,
                        'image_license' => $licensedImage['license'] ?? null,
                        'image_license_url' => $licensedImage['license_url'] ?? null,
                        'description' => $description,
                        'story' => 'منتج يمني تجريبي يعكس حرفة '.$store['craft'].' بتفاصيل محلية وأصالة تراثية.',
                        'stock' => 5 + $productIndex,
                        'is_hidden' => false,
                        'is_reported' => false,
                        'moderation_note' => null,
                    ],
                );
            }
        }
    }

    private function createProductIllustration(string $slug, string $name, string $storeName): void
    {
        $directory = public_path('images/demo/products');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
        $kind = $this->productIllustrationKind($name);
        $artwork = $this->productIllustration($kind);
        $safeName = mb_strimwidth($name, 0, 32, '...', 'UTF-8');
        $safeStore = mb_strimwidth($storeName, 0, 28, '...', 'UTF-8');

        $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800">
  <title>{{TITLE}}</title>
  <rect width="800" height="800" fill="#f4f0e5"/>
  <rect x="42" y="42" width="716" height="716" rx="18" fill="#fffefa" stroke="#d5cbb7" stroke-width="3"/>
  <rect x="116" y="105" width="568" height="430" rx="24" fill="#e9eee5"/>
  <g data-product-kind="{{KIND}}" stroke="#183c32" stroke-width="14" stroke-linecap="round" stroke-linejoin="round">
    {{ARTWORK}}
  </g>
  <text x="400" y="610" fill="#183c32" font-family="Tahoma,Arial,sans-serif" font-size="40" font-weight="700" text-anchor="middle">{{NAME}}</text>
  <text x="400" y="670" fill="#777b72" font-family="Tahoma,Arial,sans-serif" font-size="25" text-anchor="middle">{{STORE}}</text>
  <text x="400" y="720" fill="#ad5941" font-family="Tahoma,Arial,sans-serif" font-size="22" text-anchor="middle">رسم توضيحي لنوع المنتج</text>
</svg>
SVG;
        $svg = str_replace(
            ['{{TITLE}}', '{{NAME}}', '{{STORE}}', '{{KIND}}', '{{ARTWORK}}'],
            [$escape($name), $escape($safeName), $escape($safeStore), $kind, $artwork],
            $svg,
        );

        file_put_contents($directory.'/'.$slug.'.svg', $svg);
    }

    private function productIllustrationKind(string $name): string
    {
        return match (true) {
            str_contains($name, 'حزام') => 'belt',
            str_contains($name, 'جنبية') => 'dagger',
            str_contains($name, 'بخور'), str_contains($name, 'معمول العود') => 'incense-material',
            str_contains($name, 'خاتم') => 'ring',
            str_contains($name, 'قلادة') => 'necklace',
            str_contains($name, 'خلخال') => 'anklet',
            str_contains($name, 'سوار') => 'bracelet',
            str_contains($name, 'حلق'), str_contains($name, 'أقراط') => 'earrings',
            str_contains($name, 'مريّة') => str_contains($name, 'دائرية') ? 'round-mirror' : 'mirror',
            str_contains($name, 'قمرية') => 'qamariya',
            str_contains($name, 'حصيرة') => 'mat',
            str_contains($name, 'طبق خوص') => 'woven-plate',
            str_contains($name, 'حافظة خوص') => 'woven-container',
            str_contains($name, 'سلة') => 'basket',
            str_contains($name, 'مبخرة') => 'censer',
            str_contains($name, 'جرة') => 'jar',
            str_contains($name, 'مزهرية') => 'vase',
            str_contains($name, 'وعاء') => 'bowl',
            str_contains($name, 'أكواب') => 'pottery-cups',
            str_contains($name, 'حجر عقيق خام') => 'agate-stone',
            str_contains($name, 'ثوب') => 'thobe',
            str_contains($name, 'شال') => 'shawl',
            str_contains($name, 'مخدة') => 'pillow',
            str_contains($name, 'منديل') => 'napkin',
            str_contains($name, 'تطريز جدارية') => 'embroidery',
            str_contains($name, 'حقيبة') => 'bag',
            str_contains($name, 'بنت الصحن') => 'layered-cake',
            str_contains($name, 'معصوب') => 'masoob',
            str_contains($name, 'كعك'), str_contains($name, 'بسكويت') => 'cookies',
            str_contains($name, 'السمسم') => 'sesame-candy',
            str_contains($name, 'خبز طاوة') => 'flatbread',
            str_contains($name, 'خبز') => 'bread',
            str_contains($name, 'روتي'), str_contains($name, 'قرص') => 'flatbread',
            str_contains($name, 'فطائر') => 'pie',
            str_contains($name, 'محفظة') => 'wallet',
            str_contains($name, 'جراب') => 'case',
            str_contains($name, 'ميدالية') => 'keychain',
            str_contains($name, 'قطعة قماش') => 'textile',
            str_contains($name, 'غطاء منسوج') => 'woven-cover',
            str_contains($name, 'نسيج زخرفي') => 'tapestry',
            str_contains($name, 'صينية') => 'tray',
            str_contains($name, 'إبريق') => 'pitcher',
            str_contains($name, 'كأس') => 'goblet',
            str_contains($name, 'علبة هدايا') => 'gift-box',
            str_contains($name, 'علبة نحاسية') => 'metal-box',
            str_contains($name, 'مشبك شعر') => 'hair-clip',
            str_contains($name, 'طقم إكسسوارات') => 'jewelry-set',
            str_contains($name, 'بساط'), str_contains($name, 'سجادة'), str_contains($name, 'مفرش أرضي') => 'rug',
            str_contains($name, 'مجسم') => 'statue',
            str_contains($name, 'لوحة') => 'painting',
            str_contains($name, 'تذكار') => 'souvenir',
            str_contains($name, 'طقم هدية') => 'gift-set',
            default => throw new \InvalidArgumentException("No product illustration is mapped for [{$name}]."),
        };
    }

    private function productIllustration(string $kind): string
    {
        return match ($kind) {
            'dagger' => '<path d="M400 135 455 330 420 385 380 385 345 330Z" fill="#c58b58"/><path d="M400 385v100M350 415h100M370 485h60" fill="none"/>',
            'belt' => '<path d="M210 265h380v145H210z" fill="#a45b3f"/><rect x="355" y="280" width="90" height="115" rx="10" fill="none"/><circle cx="270" cy="338" r="8" fill="#f4f0e5"/><circle cx="305" cy="338" r="8" fill="#f4f0e5"/><circle cx="495" cy="338" r="8" fill="#f4f0e5"/>',
            'incense-material' => '<path d="M250 425c15-45 65-65 105-35 25-65 100-75 135-25 60-10 95 35 65 85-25 45-85 65-145 45-55 40-135 25-160-20z" fill="#a45b3f"/><path d="m310 380 20-20m75 5 18-22m80 58 22-10m-125 68 18-20m-80 12 14-18" fill="none"/>',
            'ring' => '<circle cx="400" cy="355" r="105" fill="none" stroke-width="28"/><path d="m400 195 52 65-52 45-52-45z" fill="#c58b58"/>',
            'necklace' => '<path d="M260 205c15 180 65 235 140 270 75-35 125-90 140-270" fill="none"/><path d="m400 425 50 55-50 55-50-55z" fill="#c58b58"/>',
            'bracelet', 'anklet' => '<ellipse cx="400" cy="340" rx="155" ry="92" fill="none" stroke-width="28"/><circle cx="400" cy="248" r="18" fill="#c58b58"/><circle cx="510" cy="285" r="18" fill="#c58b58"/><circle cx="290" cy="285" r="18" fill="#c58b58"/>',
            'earrings' => '<path d="M315 220a55 55 0 1 1 0 1M485 220a55 55 0 1 1 0 1" fill="none"/><path d="M315 280v50m170-50v50" fill="none"/><circle cx="315" cy="390" r="55" fill="#c58b58"/><circle cx="485" cy="390" r="55" fill="#c58b58"/>',
            'mirror' => '<rect x="285" y="150" width="230" height="330" rx="95" fill="#c58b58"/><rect x="315" y="180" width="170" height="270" rx="80" fill="#d9e8e4"/>',
            'round-mirror' => '<circle cx="400" cy="320" r="165" fill="#c58b58"/><circle cx="400" cy="320" r="125" fill="#d9e8e4"/>',
            'qamariya' => '<path d="M250 465V270a150 150 0 0 1 300 0v195z" fill="#d17d58"/><path d="M400 120v345M255 320h290M310 185l180 190M490 185 310 375" fill="none"/><path d="M275 320h250M400 145v300" fill="none" stroke="#fffefa" stroke-width="8"/>',
            'mat' => '<rect x="220" y="180" width="360" height="300" rx="12" fill="#c58b58"/><path d="M260 180v300m55-300v300m55-300v300m55-300v300m55-300v300m55-300v300M220 230h360M220 280h360M220 330h360M220 380h360M220 430h360" fill="none"/>',
            'woven-plate' => '<ellipse cx="400" cy="330" rx="190" ry="130" fill="#c58b58"/><ellipse cx="400" cy="330" rx="145" ry="90" fill="#e8c793"/><path d="M240 330h320M285 270l230 120M285 390l230-120" fill="none"/>',
            'woven-container' => '<path d="M275 235h250l-25 235H300z" fill="#c58b58"/><path d="M300 285h220M295 340h220M290 395h220M350 245v220m70-220v220" fill="none"/>',
            'basket' => '<path d="M255 260h290l-30 215H285z" fill="#c58b58"/><path d="M325 260c0-140 150-140 150 0M290 315h220M285 370h220M280 425h220M350 270v195m100-195v195" fill="none"/>',
            'jar' => '<path d="M350 180h100v65c85 40 95 85 75 220-10 65-240 65-250 0-20-135-10-180 75-220z" fill="#b96e4b"/><path d="M350 245h100m-90 125h180" fill="none"/>',
            'vase' => '<path d="M360 160h80v75c-90 80-110 150-85 250 30 35 120 35 150 0 25-100 5-170-85-250v-75" fill="#b96e4b"/><path d="M350 440h100" fill="none"/>',
            'bowl' => '<path d="M240 285h320c-15 145-75 205-160 205s-145-60-160-205z" fill="#b96e4b"/><path d="M255 320h290" fill="none"/>',
            'pottery-cups' => '<path d="M260 235h100v165c0 65-100 65-100 0zM420 235h100v165c0 65-100 65-100 0z" fill="#b96e4b"/><path d="M360 270h35a40 40 0 0 1 0 80h-35m160-80h35a40 40 0 0 1 0 80h-35" fill="none"/>',
            'agate-stone' => '<path d="m400 155 150 105-45 190-105 70-105-70-45-190z" fill="#8f3f42"/><path d="m400 155-30 190 135 105M250 260l120 85-80 105m215-190-135 85 135 20" fill="none" stroke="#d99d75"/>',
            'thobe' => '<path d="m330 190 70 45 70-45 100 110-70 65-35-35v150H335V330l-35 35-70-65z" fill="#f7f1df"/><path d="M400 240v95m-45-55h90" fill="none"/>',
            'shawl' => '<path d="m280 175 250 50-65 270-250-50z" fill="#a34f45"/><path d="m270 225 250 50m-260 20 250 50m-260 20 250 50m-260 20 250 50" fill="none" stroke="#e5c181"/>',
            'pillow' => '<rect x="235" y="220" width="330" height="230" rx="65" fill="#c58b58"/><rect x="265" y="250" width="270" height="170" rx="45" fill="none" stroke="#fffefa" stroke-dasharray="12 15"/>',
            'napkin', 'textile', 'woven-cover', 'tapestry', 'embroidery' => '<path d="m275 180 250 45v250l-250-45z" fill="#a34f45"/><path d="m305 245 190 35m-190 35 190 35m-190 35 190 35m-190 35 190 35m-95-190v195" fill="none" stroke="#e5c181"/>',
            'bag' => '<path d="M265 260h270l-20 220H285z" fill="#a45b3f"/><path d="M330 260c0-120 140-120 140 0" fill="none"/><path d="M300 320h200m-190 55h180m-170 55h160" fill="none" stroke="#e5c181"/>',
            'layered-cake' => '<ellipse cx="400" cy="400" rx="185" ry="55" fill="#a45b3f"/><path d="M215 330c0 65 370 65 370 0v70c0 70-370 70-370 0z" fill="#e5c181"/><ellipse cx="400" cy="330" rx="185" ry="55" fill="#f6d99d"/><path d="M255 330c0 45 290 45 290 0" fill="none" stroke="#a45b3f"/>',
            'masoob' => '<path d="M235 310h330c-15 135-70 185-165 185s-150-50-165-185z" fill="#c58b58"/><ellipse cx="400" cy="310" rx="165" ry="50" fill="#f1d28d"/><path d="M330 290c35-60 105-60 140 0" fill="none" stroke="#a45b3f"/><path d="M330 235c25-25 50-25 75 0m0 0c25-25 50-25 75 0" fill="none" stroke="#e2ad4f"/>',
            'cookies' => '<circle cx="320" cy="300" r="95" fill="#c58b58"/><circle cx="480" cy="365" r="100" fill="#d69a58"/><circle cx="365" cy="435" r="75" fill="#b87842"/><g fill="#613b2b" stroke="none"><circle cx="290" cy="275" r="10"/><circle cx="350" cy="320" r="10"/><circle cx="475" cy="335" r="10"/><circle cx="510" cy="390" r="10"/><circle cx="350" cy="420" r="10"/></g>',
            'sesame-candy' => '<rect x="260" y="225" width="280" height="220" rx="35" fill="#e5c181"/><g fill="#a45b3f" stroke="none"><circle cx="315" cy="280" r="10"/><circle cx="370" cy="260" r="10"/><circle cx="425" cy="300" r="10"/><circle cx="485" cy="270" r="10"/><circle cx="330" cy="355" r="10"/><circle cx="400" cy="385" r="10"/><circle cx="475" cy="355" r="10"/></g>',
            'bread' => '<path d="M245 365c0-105 70-170 155-170s155 65 155 170v65H245z" fill="#d69a58"/><path d="M330 235c-20 45-20 70 0 100m70-130c-20 45-20 70 0 100m70-70c-20 45-20 70 0 100" fill="none" stroke="#f4d18c"/>',
            'flatbread' => '<ellipse cx="400" cy="340" rx="180" ry="115" fill="#d69a58"/><path d="M260 340c70-55 210-55 280 0m-245 60c65-40 145-40 210 0" fill="none" stroke="#f4d18c"/>',
            'pie' => '<path d="M235 400a165 130 0 0 1 330 0z" fill="#d69a58"/><path d="M400 270v130m-130-65 130 65 130-65m-205-15 75 80 75-80" fill="none" stroke="#f4d18c"/>',
            'wallet' => '<rect x="245" y="225" width="310" height="210" rx="25" fill="#a45b3f"/><path d="M245 285h310v100H395a50 50 0 0 1 0-100h160" fill="#c58b58"/><circle cx="430" cy="335" r="10" fill="#f4f0e5"/>',
            'case' => '<rect x="285" y="185" width="230" height="300" rx="30" fill="#a45b3f"/><path d="M330 245h140m-140 65h140m-140 65h95" fill="none" stroke="#e5c181"/>',
            'keychain' => '<circle cx="400" cy="220" r="65" fill="none"/><path d="M400 285v55m-70 0h140l-20 140h-100z" fill="#a45b3f"/>',
            'tray' => '<ellipse cx="400" cy="340" rx="205" ry="125" fill="#c58b58"/><ellipse cx="400" cy="340" rx="155" ry="80" fill="none" stroke="#f4d18c"/><circle cx="400" cy="340" r="40" fill="none" stroke="#f4d18c"/>',
            'pitcher' => '<path d="M345 195h110v65l55 55v165H290V315l55-55z" fill="#c58b58"/><path d="M455 285h55a55 55 0 0 1 0 110h-55M345 195h110" fill="none"/>',
            'goblet' => '<path d="M300 200h200l-25 145c-10 55-40 80-75 80s-65-25-75-80z" fill="#c58b58"/><path d="M400 425v60m-75 0h150" fill="none"/>',
            'censer' => '<path d="M315 400h170l-25 80H340zM350 400l25-90h50l25 90M355 310h90l-20-45h-50z" fill="#c58b58"/><path d="M375 235c-25-30 20-40 0-70m50 70c25-30-20-40 0-70" fill="none"/>',
            'metal-box' => '<rect x="260" y="260" width="280" height="200" rx="18" fill="#c58b58"/><path d="M260 315h280m-190-55v200m100-200v200" fill="none" stroke="#f4d18c"/>',
            'hair-clip' => '<path d="M270 310c80-100 180-100 260 0-80 100-180 100-260 0z" fill="#c58b58"/><path d="M300 310h200m-170-35 140 70m-140 0 140-70" fill="none"/>',
            'jewelry-set' => '<circle cx="335" cy="330" r="65" fill="none" stroke-width="24"/><path d="M420 230c10 110 40 145 80 170-40 25-70 45-80 90" fill="none"/><path d="m420 430 35 40-35 40-35-40z" fill="#c58b58"/>',
            'rug' => '<rect x="260" y="145" width="280" height="360" fill="#a45b3f"/><path d="M295 185h210v280H295zM330 220h140v210H330zM260 200h-45m45 55h-45m45 55h-45m45 55h-45m45 55h-45m325-275h45m-45 55h45m-45 55h45m-45 55h45m-45 55h45" fill="none" stroke="#e5c181"/>',
            'statue' => '<circle cx="400" cy="195" r="60" fill="#c58b58"/><path d="M330 270h140l55 175H275z" fill="#a45b3f"/><path d="M350 320h100m-120 65h140" fill="none" stroke="#e5c181"/>',
            'painting' => '<rect x="240" y="165" width="320" height="300" fill="#c58b58"/><rect x="275" y="200" width="250" height="230" fill="#d9e8e4"/><path d="M300 390l75-100 55 60 45-80 40 120z" fill="#a45b3f" stroke="none"/>',
            'souvenir' => '<path d="M280 475V260h45V190h50v-55h50v55h50v70h45v215z" fill="#c58b58"/><path d="M350 475V340a50 50 0 0 1 100 0v135M325 290h150" fill="none" stroke="#a45b3f"/>',
            'gift-box' => '<rect x="250" y="260" width="300" height="210" rx="15" fill="#a45b3f"/><path d="M230 245h340v65H230zM385 245v225" fill="#c58b58"/><path d="M400 245c-90-90-150 0-15 15m15-15c90-90 150 0 15 15" fill="none"/>',
            'gift-set' => '<rect x="245" y="315" width="145" height="150" fill="#a45b3f"/><rect x="410" y="260" width="145" height="205" fill="#c58b58"/><path d="M245 355h145m-75-40v150m95-160h145m-75-45v205" fill="none" stroke="#f4d18c"/>',
            default => throw new \InvalidArgumentException("No product artwork is defined for [{$kind}]."),
        };
    }
}
