<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Əgər User və Company yoxdursa, əvvəlcə onları yarat
        if (User::count() === 0 || Company::count() === 0) {
            $this->command->warn('User və ya Company yoxdur. Əvvəlcə UserSeeder və CompanySeeder işə salın.');
            return;
        }

        // Test maşınları
        $testCompany = Company::first();
        $testDrivers = User::where('role', 'driver')->take(3)->get();

        if ($testDrivers->count() > 0) {
            $testCars = [
                [
                    'dqn' => '10-AA-123',
                    'user_id' => $testDrivers[0]->id,
                    'company_id' => $testCompany->id,
                    'status' => true,
                    'marka' => 'Mercedes-Benz',
                    'model' => 'Sprinter',
                    'year' => 2020,
                    'empty_weight' => 2100.50,
                    'license_file' => 'licenses/test_license_1.pdf',
                    'note' => 'Test maşını - yaxşı vəziyyətdə',
                ],
                [
                    'dqn' => '10-BB-456',
                    'user_id' => $testDrivers[1]->id ?? $testDrivers[0]->id,
                    'company_id' => $testCompany->id,
                    'status' => true,
                    'marka' => 'Isuzu',
                    'model' => 'NPR',
                    'year' => 2019,
                    'empty_weight' => 3200.00,
                    'license_file' => 'licenses/test_license_2.pdf',
                    'note' => null,
                ],
                [
                    'dqn' => '77-CC-789',
                    'user_id' => $testDrivers[2]->id ?? $testDrivers[0]->id,
                    'company_id' => $testCompany->id,
                    'status' => false,
                    'marka' => 'GAZ',
                    'model' => 'Gazelle',
                    'year' => 2015,
                    'empty_weight' => 1850.00,
                    'license_file' => null,
                    'note' => 'Təmir gözləyir - qeyri-aktiv',
                ],
            ];

            foreach ($testCars as $car) {
                Car::create($car);
            }
        }

        // Hər driver üçün 1-3 maşın yarat
        $drivers = User::where('role', 'driver')->get();

        foreach ($drivers as $driver) {
            $carCount = fake()->numberBetween(1, 3);

            Car::factory()
                ->count($carCount)
                ->forDriver($driver)
                ->create();
        }

        // Yüngül kommersiya maşınları - 20
        Car::factory()
            ->count(20)
            ->lightCommercial()
            ->active()
            ->create();

        // Orta yük maşınları - 25
        Car::factory()
            ->count(25)
            ->mediumTruck()
            ->active()
            ->create();

        // Ağır yük maşınları - 15
        Car::factory()
            ->count(15)
            ->heavyTruck()
            ->active()
            ->create();

        // Yeni maşınlar - 10
        Car::factory()
            ->count(10)
            ->newVehicle()
            ->withLicense()
            ->create();

        // Köhnə maşınlar - 8
        Car::factory()
            ->count(8)
            ->old()
            ->create();

        // Lisenziyasız maşınlar - 5
        Car::factory()
            ->count(5)
            ->withoutLicense()
            ->create();

        // Qeyri-aktiv maşınlar - 10
        Car::factory()
            ->count(10)
            ->inactive()
            ->create();

        // Random maşınlar - 15
        Car::factory()
            ->count(15)
            ->create();
    }
}
