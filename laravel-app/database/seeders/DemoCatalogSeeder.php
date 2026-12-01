<?php

namespace Database\Seeders;

// يملأ كتالوج العرض ببيانات حقيقية للتنظيم دون استبدال السجلات الموجودة.
use App\Models\Product;
use App\Support\DemoCatalog;
use Illuminate\Database\Seeder;

class DemoCatalogSeeder extends Seeder
{
    // يضيف منتجات العرض ويحدّث مسار صورها دون استبدال بقية بياناتها.
    public function run(): void
    {
        foreach (app(DemoCatalog::class)->products() as $product) {
            $record = Product::query()->firstOrCreate(
                ['slug' => $product['slug']],
                [...$product, 'seller_user_id' => null],
            );

            if ($record->seller_user_id === null && $record->image !== $product['image']) {
                $record->update(['image' => $product['image']]);
            }
        }
    }
}
