<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->after('admin_notes');
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE leads MODIFY COLUMN status ENUM('new', 'contacted', 'negotiating', 'completed', 'closed', 'spam') NOT NULL DEFAULT 'new'");
        }
    }

    public function down(): void
    {
        DB::table('leads')->where('status', 'spam')->update(['status' => 'closed']);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE leads MODIFY COLUMN status ENUM('new', 'contacted', 'negotiating', 'completed', 'closed') NOT NULL DEFAULT 'new'");
        }

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('ip_address');
        });
    }
};
