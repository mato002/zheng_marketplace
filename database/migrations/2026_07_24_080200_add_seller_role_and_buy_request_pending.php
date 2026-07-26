<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'user', 'seller') NOT NULL DEFAULT 'user'");
            DB::statement("ALTER TABLE buy_requests MODIFY status ENUM('pending', 'active', 'fulfilled', 'archived') NOT NULL DEFAULT 'active'");
        }
        // SQLite stores enums as strings — no schema change required.
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::table('users')->where('role', 'seller')->update(['role' => 'user']);
            DB::table('buy_requests')->where('status', 'pending')->update(['status' => 'archived']);
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'user') NOT NULL DEFAULT 'user'");
            DB::statement("ALTER TABLE buy_requests MODIFY status ENUM('active', 'fulfilled', 'archived') NOT NULL DEFAULT 'active'");
        }
    }
};
