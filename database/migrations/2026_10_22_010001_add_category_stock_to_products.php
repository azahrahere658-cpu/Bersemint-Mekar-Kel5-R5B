<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->foreignId('category_id')->nullable()->after('category')->constrained('categories')->nullOnDelete();
            $t->integer('stock')->default(0)->after('price');
            $t->integer('low_stock_threshold')->default(5)->after('stock');
        });
    }
    public function down(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->dropConstrainedForeignId('category_id');
            $t->dropColumn(['stock','low_stock_threshold']);
        });
    }
};