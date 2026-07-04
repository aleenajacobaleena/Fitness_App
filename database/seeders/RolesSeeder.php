<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the roles table with default roles.
     */
    public function run(): void
    {
        DB::table('roles')->upsert([
            ['name' => 'Admin', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Client', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Trainer', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ], ['name']);
    }
}
