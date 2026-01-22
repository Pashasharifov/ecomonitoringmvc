<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Test admin user
        User::create([
            'fin_code' => 'ABC1234',
            'company_id' => 1,
            'first_name' => 'Admin',
            'last_name' => 'User',
            'father_name' => 'Test',
            'birth_date' => '1990-01-01',
            'role' => 'admin',
            'status' => true,
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        // Test operator user
        User::create([
            'fin_code' => '7NY2DAC',
            'company_id' => 1,
            'first_name' => 'Operator',
            'last_name' => 'User',
            'father_name' => 'Test',
            'birth_date' => '1995-05-15',
            'role' => 'operator',
            'status' => true,
            'email' => 'operator@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
        ]);

        // Test driver user
        User::create([
            'fin_code' => '3NY3SAX',
            'company_id' => 1,
            'first_name' => 'Driver',
            'last_name' => 'User',
            'father_name' => 'Test',
            'birth_date' => '1992-03-20',
            'role' => 'driver',
            'status' => true,
            'email' => 'driver@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
        ]);

        // Random users - 10 admin
        User::factory()
            ->count(10)
            ->admin()
            ->create();

        // Random users - 20 operator
        User::factory()
            ->count(20)
            ->operator()
            ->create();

        // Random users - 30 driver
        User::factory()
            ->count(30)
            ->driver()
            ->create();

        // Random inactive users - 5
        User::factory()
            ->count(5)
            ->inactive()
            ->create();
    }
}
