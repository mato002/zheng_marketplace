<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('blockchain_verification_status')->nullable()->after('payment_note');
            $table->text('blockchain_verification_message')->nullable()->after('blockchain_verification_status');
            $table->timestamp('blockchain_checked_at')->nullable()->after('blockchain_verification_message');
            $table->unsignedSmallInteger('blockchain_check_attempts')->default(0)->after('blockchain_checked_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'blockchain_verification_status',
                'blockchain_verification_message',
                'blockchain_checked_at',
                'blockchain_check_attempts',
            ]);
        });
    }
};
