<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            CompanySeeder::class,        // 1. İlk - foreign key yoxdur
            OrganizationSeeder::class,   // 2. İlk - foreign key yoxdur
            UtilizerSeeder::class,       // 3. İlk - foreign key yoxdur
            WasteTypeSeeder::class,      // 4. İlk - foreign key yoxdur
            UserSeeder::class,           // 5. Company lazımdır
            CarSeeder::class,            // 6. User və Company lazımdır
            OrderSeeder::class,          // 7. ƏN SONDA - hamısı lazımdır
        ]);
    }
}
