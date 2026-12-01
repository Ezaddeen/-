<?php

namespace App\Support;

class SanaaLocations
{
    public static function governorates(): array
    {
        return ['أمانة العاصمة', 'محافظة صنعاء'];
    }

    public static function districts(string $governorate = ''): array
    {
        if ($governorate === 'محافظة صنعاء') {
            return [
                'بني الحارث',
                'سنحان وبني بهلول',
                'صعفان',
                'الحيمة الداخلية',
                'الحيمة الخارجية',
                'أرحب',
                'خولان',
                'بلاد الطيال',
                'المناخ',
                'بني مطر',
                'نهم',
                'جحانة',
                'الطويلة',
                'همدان',
                'بني ضبيان',
            ];
        }

        return [
            'معين',
            'الثورة',
            'السبعين',
            'الصافية',
            'الوحدة',
            'شعوب',
            'بني الحارث',
            'معبر',
            'أزال',
            'التحرير',
            'النهضة',
            'صنعاء القديمة',
        ];
    }
}
