<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'ubl-dmc-influencerbase@gmail.com'], // unique key
            [
                'name' => 'Admin',
                'email' => 'ubl-dmc-influencerbase@gmail.com',
                'password' => Hash::make('influencerbase$ubl2025'),
                'role' => 'admin',
                'agency_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
