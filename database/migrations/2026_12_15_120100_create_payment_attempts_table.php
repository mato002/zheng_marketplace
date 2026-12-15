<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('provider', 32);
            $table->string('reference')->unique();
            $table->unsignedBigInteger('amount_subunits');
            $table->string('currency', 3);
            $table->string('status', 32)->default('initialized');
            $table->string('authorization_url', 2048)->nullable();
            $table->string('provider_transaction_id')->nullable();
            $table->json('provider_data')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_attempts');
    }
};
