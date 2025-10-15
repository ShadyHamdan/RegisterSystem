<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // if admin account exists already
        $adminEmail = 'admin@example.com';
        $existingAdmin = User::where('email', $adminEmail)->first();

        if (!$existingAdmin) {
            User::create([
                'FirstName' => 'Admin User',
                'LastName'=> 'Admin User',
                'email' => $adminEmail,
                'PhoneNumber' => '1234567890',
                'password' => Hash::make('admin123'),

                'balance'=>'0',
                'role' => 'admin',
            ]);

            $this->command->info('Admin user created successfully.');
        } else {
            $this->command->info('Admin user already exists.');
        }
    }
}
