<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_applications', function (Blueprint $table): void {
            $table->dropUnique(['user_id']);
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('seller_application_id')
                ->nullable()
                ->after('seller_user_id')
                ->constrained('seller_applications')
                ->nullOnDelete();
        });

        $applications = DB::table('seller_applications')->orderBy('id')->get();
        $applicationsByUser = [];

        foreach ($applications as $application) {
            $slug = $application->store_slug;
            if ($slug === null || $slug === '') {
                $base = Str::slug($application->shop_name) ?: 'store-'.$application->id;
                $slug = $base;
                $suffix = 1;
                while (DB::table('seller_applications')->where('store_slug', $slug)->where('id', '<>', $application->id)->exists()) {
                    $slug = $base.'-'.$suffix++;
                }
                DB::table('seller_applications')->where('id', $application->id)->update(['store_slug' => $slug]);
            }

            $applicationsByUser[$application->user_id] = [
                'id' => $application->id,
                'store_slug' => $slug,
                'shop_name' => $application->shop_name,
            ];

            DB::table('products')
                ->where('seller_user_id', $application->user_id)
                ->whereNull('seller_application_id')
                ->update([
                    'seller_application_id' => $application->id,
                    'artisan_slug' => $slug,
                    'artisan' => $application->shop_name,
                ]);
        }

        DB::table('orders')->select(['id', 'items'])->orderBy('id')->chunkById(100, function ($orders) use ($applicationsByUser): void {
            foreach ($orders as $order) {
                $items = json_decode((string) $order->items, true);
                if (! is_array($items)) {
                    continue;
                }

                $changed = false;
                foreach ($items as &$item) {
                    $application = $applicationsByUser[$item['seller_user_id'] ?? 0] ?? null;
                    if ($application === null || isset($item['seller_application_id'])) {
                        continue;
                    }

                    $item['seller_application_id'] = $application['id'];
                    $item['artisan_slug'] = $application['store_slug'];
                    $item['artisan'] = $application['shop_name'];
                    $changed = true;
                }
                unset($item);

                if ($changed) {
                    DB::table('orders')->where('id', $order->id)->update([
                        'items' => json_encode($items, JSON_THROW_ON_ERROR),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        $hasMultipleStores = DB::table('seller_applications')
            ->select('user_id')
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();
        if ($hasMultipleStores) {
            throw new RuntimeException('Cannot roll back multiple stores while users own more than one store.');
        }

        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('seller_application_id');
        });

        Schema::table('seller_applications', function (Blueprint $table): void {
            $table->unique('user_id');
        });
    }
};
