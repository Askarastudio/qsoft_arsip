<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@qsoft.com',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Petugas User
        User::create([
            'name' => 'Petugas Arsip',
            'email' => 'petugas@qsoft.com',
            'username' => 'petugas',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
            'email_verified_at' => now(),
        ]);

        // Create Viewer User
        User::create([
            'name' => 'Viewer',
            'email' => 'viewer@qsoft.com',
            'username' => 'viewer',
            'password' => Hash::make('viewer123'),
            'role' => 'viewer',
            'email_verified_at' => now(),
        ]);
        
        $this->command->info('Default users created successfully!');
        $this->command->info('Admin: admin / admin123');
        $this->command->info('Petugas: petugas / petugas123');
        $this->command->info('Viewer: viewer / viewer123');
    }
}
