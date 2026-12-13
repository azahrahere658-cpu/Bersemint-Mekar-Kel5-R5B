<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $t) {
            $t->string('shipping_method', 60)->nullable()->after('customer_phone');
            $t->unsignedBigInteger('shipping_cost')->default(0)->after('shipping_method');
            $t->string('shipping_status', 40)->default('pending')->after('shipping_cost');
            $t->text('shipping_address')->nullable()->after('shipping_status');
            $t->string('tracking_number', 80)->nullable()->after('shipping_address');
        });
    }
    public function down(): void {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn(['shipping_method','shipping_cost','shipping_status','shipping_address','tracking_number']);
        });
    }
};