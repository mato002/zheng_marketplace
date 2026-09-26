<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected function dropOrderForeignIfExists(string $column): void
    {
        $constraint = "orders_{$column}_foreign";

        $exists = DB::selectOne(
            "SELECT 1
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND CONSTRAINT_NAME = ?
             LIMIT 1",
            ['orders', $constraint]
        );

        if ($exists) {
            DB::statement("ALTER TABLE orders DROP FOREIGN KEY `{$constraint}`");
        }
    }

    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number')->nullable()->unique()->after('id');
            $table->string('guest_name')->nullable()->after('buyer_id');
            $table->string('guest_email')->nullable()->after('guest_name');
            $table->string('guest_telegram')->nullable()->after('guest_email');
            $table->string('payment_method')->default('usdt')->after('amount');
            $table->string('payment_network')->nullable()->after('payment_method');
            $table->string('payment_address')->nullable()->after('payment_network');
            $table->decimal('payment_amount_usdt', 12, 2)->nullable()->after('payment_address');
            $table->string('tx_hash')->nullable()->after('payment_amount_usdt');
            $table->string('payment_status')->default('awaiting_payment')->after('tx_hash');
            $table->timestamp('payment_submitted_at')->nullable()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('payment_submitted_at');
            $table->text('payment_note')->nullable()->after('paid_at');
            $table->unsignedBigInteger('confirmed_by')->nullable()->after('payment_note');
        });

        // Allow guest checkout (buyer) and platform-owned sales (seller).
        $this->dropOrderForeignIfExists('buyer_id');
        $this->dropOrderForeignIfExists('seller_id');

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE orders MODIFY buyer_id BIGINT UNSIGNED NULL');
            DB::statement('ALTER TABLE orders MODIFY seller_id BIGINT UNSIGNED NULL');
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('buyer_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('seller_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('confirmed_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        $this->dropOrderForeignIfExists('confirmed_by');
        $this->dropOrderForeignIfExists('buyer_id');
        $this->dropOrderForeignIfExists('seller_id');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'order_number',
                'guest_name',
                'guest_email',
                'guest_telegram',
                'payment_method',
                'payment_network',
                'payment_address',
                'payment_amount_usdt',
                'tx_hash',
                'payment_status',
                'payment_submitted_at',
                'paid_at',
                'payment_note',
                'confirmed_by',
            ]);
        });

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE orders MODIFY buyer_id BIGINT UNSIGNED NOT NULL');
            DB::statement('ALTER TABLE orders MODIFY seller_id BIGINT UNSIGNED NOT NULL');
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('buyer_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('seller_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
