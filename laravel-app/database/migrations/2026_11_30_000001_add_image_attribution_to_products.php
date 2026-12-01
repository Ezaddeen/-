<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('image_source_url', 500)->nullable();
            $table->string('image_attribution', 255)->nullable();
            $table->string('image_license', 80)->nullable();
            $table->string('image_license_url', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn([
                'image_source_url',
                'image_attribution',
                'image_license',
                'image_license_url',
            ]);
        });
    }
};
