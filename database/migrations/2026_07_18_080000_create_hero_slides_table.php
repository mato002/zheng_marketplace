<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('highlighted_text')->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->text('image_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('hero_slides')->insert([
            [
                'title' => 'Global Crypto Services &',
                'highlighted_text' => 'Verification Marketplace',
                'description' => 'Discover premium exchange verifications, bank accounts, and crypto services. Connect instantly via Telegram or WhatsApp.',
                'image_url' => 'https://images.unsplash.com/photo-1639762681485-074b7f4fc661?q=80&w=2070&auto=format&fit=crop',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Secure & Verified',
                'highlighted_text' => 'Enterprise Solutions',
                'description' => 'Get fast access to fully verified crypto merchant accounts and corporate setups globally.',
                'image_url' => 'https://images.unsplash.com/photo-1621416894569-0f39ed31d247?q=80&w=2070&auto=format&fit=crop',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Seamless Digital',
                'highlighted_text' => 'Banking Access',
                'description' => 'Open premium digital bank accounts globally with our trusted verification partners.',
                'image_url' => 'https://images.unsplash.com/photo-1620321023374-d1a68fbc720d?q=80&w=2070&auto=format&fit=crop',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
