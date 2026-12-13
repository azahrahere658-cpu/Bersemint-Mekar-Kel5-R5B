<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('stock_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->enum('type', ['in','out','adjustment']);
            $t->integer('qty');
            $t->integer('stock_before')->default(0);
            $t->integer('stock_after')->default(0);
            $t->string('note', 255)->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('stock_logs'); }
};