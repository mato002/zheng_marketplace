<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('download_token', 64)->nullable()->unique()->after('order_number');
        });

        if (Schema::hasTable('orders')) {
            foreach (DB::table('orders')->whereNull('download_token')->pluck('id') as $orderId) {
                DB::table('orders')->where('id', $orderId)->update([
                    'download_token' => Str::random(64),
                ]);
            }
        }

        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('seller_id')->nullable()->after('country_id')->constrained('users')->nullOnDelete();
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'service_id']);
        });

        Schema::table('buy_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('buy_requests', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('buy_requests', function (Blueprint $table) {
            if (Schema::hasColumn('buy_requests', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });

        Schema::dropIfExists('wishlists');

        Schema::table('services', function (Blueprint $table) {
            $table->dropConstrainedForeignId('seller_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('download_token');
        });
    }
};
