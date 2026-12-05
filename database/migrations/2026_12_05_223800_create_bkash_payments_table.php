<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bkash_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('order_id')->nullable()->unique();
            $table->string('session_hash', 64)->index();
            $table->string('payment_id')->unique();
            $table->string('trx_id')->nullable()->index();
            $table->string('invoice_number');
            $table->decimal('amount', 10, 2);
            $table->string('currency')->default('BDT');
            $table->enum('status', ['initiated', 'completed', 'failed', 'cancelled']);
            $table->timestamp('execution_started_at')->nullable();
            $table->json('api_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bkash_payments');
    }
};
