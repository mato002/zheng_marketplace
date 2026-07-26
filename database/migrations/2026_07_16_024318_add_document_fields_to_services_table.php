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
        Schema::table('services', function (Blueprint $table) {
            $table->string('document_path')->nullable()->after('featured_image');
            $table->string('document_original_name')->nullable()->after('document_path');
            $table->boolean('is_digital_download')->default(false)->after('document_original_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['document_path', 'document_original_name', 'is_digital_download']);
        });
    }
};
