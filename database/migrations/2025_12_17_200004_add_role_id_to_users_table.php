<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained()->onDelete('set null');
        });

        // Migrate existing admin users to Admin role (id=1)
        // Migrate existing non-admin users to User role (id=3)
        // This assumes roles are seeded first with: Admin(1), Employee(2), User(3)
        DB::statement('UPDATE users SET role_id = 1 WHERE admin = 1');
        DB::statement('UPDATE users SET role_id = 3 WHERE admin = 0');

        // Drop the old admin column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('admin')->default(false);
        });

        // Restore admin values based on role_id
        DB::statement('UPDATE users SET admin = 1 WHERE role_id = 1');
        DB::statement('UPDATE users SET admin = 0 WHERE role_id != 1');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};
