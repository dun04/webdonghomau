<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('brand_id')
                ->nullable()
                ->after('category_id')
                ->constrained('brands')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });

        $defaultBrandId = DB::table('brands')->orderBy('id')->value('id');

        if ($defaultBrandId === null) {
            $defaultBrandId = DB::table('brands')->insertGetId([
                'name' => 'Chưa phân loại thương hiệu',
                'slug' => 'chua-phan-loai-thuong-hieu',
                'country' => 'Đang cập nhật',
                'line' => 'Watch Collection',
                'note' => 'Thương hiệu mặc định cho dữ liệu cũ.',
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('products')->whereNull('brand_id')->update(['brand_id' => $defaultBrandId]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('brand_id');
        });
    }
};
