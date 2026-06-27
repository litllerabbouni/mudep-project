<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rename existing MUDEP roles/role_user so Spatie can create its own tables.
     */
    public function up(): void
    {
        if (Schema::hasTable('roles') && ! Schema::hasTable('mudep_roles_backup')) {
            Schema::rename('roles', 'mudep_roles_backup');
        }
        if (Schema::hasTable('role_user') && ! Schema::hasTable('mudep_role_user_backup')) {
            Schema::rename('role_user', 'mudep_role_user_backup');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('mudep_roles_backup')) {
            Schema::rename('mudep_roles_backup', 'roles');
        }
        if (Schema::hasTable('mudep_role_user_backup')) {
            Schema::rename('mudep_role_user_backup', 'role_user');
        }
    }
};
