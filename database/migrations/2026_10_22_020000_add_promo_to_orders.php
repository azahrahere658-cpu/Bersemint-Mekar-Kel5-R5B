<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $t) {
            $t->string('promo_code', 40)->nullable()->after('customer_phone');
            $t->unsignedBigInteger('discount')->default(0)->after('promo_code');
        });
    }
    public function down(): void {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn(['promo_code','discount']);
        });
    }
};
