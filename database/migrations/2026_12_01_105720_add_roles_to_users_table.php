<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $newRoles = [
        'user', 'sergeant', 'teacher', 'curator',
        'study_office', 'admin', 'dispatcher', 'commander',
    ];

    private array $oldRoles = ['user', 'sergeant', 'admin', 'curator'];

    public function up(): void
    {
        $driver = DB::connection()->getDriverName();
        $roles = implode("','", $this->newRoles);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role`
                ENUM('{$roles}') NOT NULL DEFAULT 'user'");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check");
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check
                CHECK (role IN ('{$roles}'))");
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();
        $roles = implode("','", $this->oldRoles);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role`
                ENUM('{$roles}') NOT NULL DEFAULT 'user'");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check");
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check
                CHECK (role IN ('{$roles}'))");
        }
    }
};
