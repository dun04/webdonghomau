<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('shipping_method')->default('delivery')->after('payment_method');
            $table->string('shipping_city')->nullable()->after('shipping_method');
            $table->string('shipping_ward')->nullable()->after('shipping_city');
            $table->string('shipping_street')->nullable()->after('shipping_ward');
            $table->string('shipping_note', 500)->nullable()->after('shipping_street');
            $table->string('pickup_store_choice')->nullable()->after('shipping_note');
            $table->string('other_receiver_salutation', 10)->nullable()->after('pickup_store_choice');
            $table->string('other_receiver_name')->nullable()->after('other_receiver_salutation');
            $table->string('other_receiver_phone')->nullable()->after('other_receiver_name');

            $table->index('shipping_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex(['shipping_method']);
            $table->dropColumn([
                'shipping_method',
                'shipping_city',
                'shipping_ward',
                'shipping_street',
                'shipping_note',
                'pickup_store_choice',
                'other_receiver_salutation',
                'other_receiver_name',
                'other_receiver_phone',
            ]);
        });
    }
};
