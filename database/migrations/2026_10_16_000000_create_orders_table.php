<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 50)->unique();            // dikirim ke Midtrans
            $table->unsignedBigInteger('user_id')->nullable();   // null = tamu (proyek ini belum punya login pelanggan)
            $table->string('customer_name', 120);
            $table->string('customer_email', 160);
            $table->string('customer_phone', 30);
            $table->json('items');                               // snapshot: [{id,name,price,qty}]
            $table->unsignedBigInteger('gross_amount');
            $table->string('transaction_status', 20)->default('pending'); // pending|settlement|challenge|deny|cancel|expire|failure
            $table->string('payment_type', 40)->nullable();
            $table->string('fraud_status', 20)->nullable();
            $table->string('transaction_id', 64)->nullable();    // id transaksi dari Midtrans
            $table->string('snap_token')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['transaction_status', 'created_at']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
