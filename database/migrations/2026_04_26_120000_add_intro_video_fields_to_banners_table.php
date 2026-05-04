<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('banners')) {
            return;
        }

        $missingVideoPath = ! Schema::hasColumn('banners', 'video_path');
        $missingDescription = ! Schema::hasColumn('banners', 'description');

        if (! $missingVideoPath && ! $missingDescription) {
            return;
        }

        Schema::table('banners', function (Blueprint $table) use ($missingVideoPath, $missingDescription): void {
            if ($missingVideoPath) {
                $table->string('video_path')->nullable()->after('image_path');
            }

            if ($missingDescription) {
                $table->text('description')->nullable()->after('subtitle');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('banners')) {
            return;
        }

        $hasVideoPath = Schema::hasColumn('banners', 'video_path');
        $hasDescription = Schema::hasColumn('banners', 'description');

        if (! $hasVideoPath && ! $hasDescription) {
            return;
        }

        Schema::table('banners', function (Blueprint $table) use ($hasVideoPath, $hasDescription): void {
            if ($hasVideoPath) {
                $table->dropColumn('video_path');
            }

            if ($hasDescription) {
                $table->dropColumn('description');
            }
        });
    }
};
