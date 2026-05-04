<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('shipping_city')->nullable()->after('phone');
            $table->string('shipping_ward')->nullable()->after('shipping_city');
            $table->string('shipping_street')->nullable()->after('shipping_ward');
            $table->string('shipping_note', 500)->nullable()->after('shipping_street');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['shipping_city', 'shipping_ward', 'shipping_street', 'shipping_note']);
        });
    }
};
