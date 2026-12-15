<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_currency', 3)->default('USD');
            $table->text('dispute_reason')->nullable();
            $table->timestamp('disputed_at')->nullable();
            $table->timestamp('dispute_resolved_at')->nullable();
            $table->decimal('commission_percent', 5, 2)->default(0);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('fulfillment_status', 32)->default('pending');
            $table->longText('delivery_message')->nullable();
            $table->string('delivery_file_path')->nullable();
            $table->string('delivery_file_name')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['fulfillment_status', 'delivery_message', 'delivery_file_path', 'delivery_file_name', 'delivered_at', 'accepted_at']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_currency', 'dispute_reason', 'disputed_at', 'dispute_resolved_at', 'commission_percent']);
        });
    }
};
