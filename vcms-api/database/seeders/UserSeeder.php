<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@vcms.test',
            'password' => Hash::make('password'),
            'phone' => '09101234567',
            'role' => 'admin',
            'status' => 'approved',
            'is_active' => true,
        ]);

        // Create enforcer user
        User::create([
            'name' => 'Enforcer One',
            'email' => 'enforcer@vcms.test',
            'password' => Hash::make('password'),
            'phone' => '09107654321',
            'role' => 'enforcer',
            'status' => 'approved',
            'is_active' => true,
        ]);

        // Create front desk user
        User::create([
            'name' => 'Front Desk Staff',
            'email' => 'frontdesk@vcms.test',
            'password' => Hash::make('password'),
            'phone' => '09109876543',
            'role' => 'front_desk',
            'status' => 'approved',
            'is_active' => true,
        ]);
    }
}
