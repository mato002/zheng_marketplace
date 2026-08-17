<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('buy_request_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('inquiry_type', ['buy', 'sell', 'question']);
            $table->string('customer_name');
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email')->nullable();
            $table->enum('preferred_platform', ['telegram', 'whatsapp', 'wechat', 'signal', 'discord', 'email', 'other']);
            $table->string('contact_handle');
            $table->text('message');
            $table->string('attachment_path')->nullable();
            $table->enum('status', ['new', 'contacted', 'negotiating', 'completed', 'closed', 'spam'])->default('new');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
