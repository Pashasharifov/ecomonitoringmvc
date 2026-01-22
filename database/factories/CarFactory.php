<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $carData = $this->getRandomCarData();

        return [
            'dqn' => $this->generateAzerbaijanPlate(),
            'user_id' => User::factory(),
            'company_id' => Company::factory(),
            'status' => fake()->boolean(90), // 90% aktiv
            'marka' => $carData['marka'],
            'model' => $carData['model'],
            'year' => fake()->numberBetween(2010, 2024),
            'empty_weight' => fake()->randomFloat(2, 1500, 5000), // kg
            'license_file' => fake()->boolean(70) ? 'licenses/license_' . fake()->uuid() . '.pdf' : null,
            'note' => fake()->boolean(30) ? fake()->sentence() : null,
        ];
    }

    /**
     * Azərbaycan dövlət qeydiyyat nişanı (DQN) generatoru
     * Format: XX-YY-ZZZ (məs: 10-AA-123)
     */
    private function generateAzerbaijanPlate(): string
    {
        $regionCodes = [
            '01', '10', '20', '30', '40', '50', '60', '70', '77', '90', '99'
        ];

        $region = fake()->randomElement($regionCodes);
        $letters = strtoupper(fake()->lexify('??'));
        $numbers = fake()->numerify('###');

        return "{$region}-{$letters}-{$numbers}";
    }

    /**
     * Azərbaycanda populyar olan avtomobil markaları və modelləri
     */
    private function getRandomCarData(): array
    {
        $cars = [
            // Mercedes
            ['marka' => 'Mercedes-Benz', 'model' => 'Sprinter'],
            ['marka' => 'Mercedes-Benz', 'model' => 'Vito'],
            ['marka' => 'Mercedes-Benz', 'model' => 'Actros'],

            // MAN
            ['marka' => 'MAN', 'model' => 'TGX'],
            ['marka' => 'MAN', 'model' => 'TGL'],
            ['marka' => 'MAN', 'model' => 'TGM'],

            // Isuzu
            ['marka' => 'Isuzu', 'model' => 'NQR'],
            ['marka' => 'Isuzu', 'model' => 'NPR'],
            ['marka' => 'Isuzu', 'model' => 'ELF'],

            // Hyundai
            ['marka' => 'Hyundai', 'model' => 'HD78'],
            ['marka' => 'Hyundai', 'model' => 'Porter'],
            ['marka' => 'Hyundai', 'model' => 'Mighty'],

            // Ford
            ['marka' => 'Ford', 'model' => 'Transit'],
            ['marka' => 'Ford', 'model' => 'Cargo'],

            // GAZ (Qaz)
            ['marka' => 'GAZ', 'model' => 'Gazelle'],
            ['marka' => 'GAZ', 'model' => 'Valdai'],

            // KAMAZ
            ['marka' => 'KAMAZ', 'model' => '5320'],
            ['marka' => 'KAMAZ', 'model' => '65115'],

            // Volvo
            ['marka' => 'Volvo', 'model' => 'FH'],
            ['marka' => 'Volvo', 'model' => 'FM'],

            // Scania
            ['marka' => 'Scania', 'model' => 'R-Series'],
            ['marka' => 'Scania', 'model' => 'G-Series'],

            // Iveco
            ['marka' => 'Iveco', 'model' => 'Daily'],
            ['marka' => 'Iveco', 'model' => 'Eurocargo'],

            // Renault
            ['marka' => 'Renault', 'model' => 'Master'],
            ['marka' => 'Renault', 'model' => 'Trucks'],

            // Fiat
            ['marka' => 'Fiat', 'model' => 'Ducato'],

            // Toyota
            ['marka' => 'Toyota', 'model' => 'Hiace'],
            ['marka' => 'Toyota', 'model' => 'Dyna'],
        ];

        return fake()->randomElement($cars);
    }

    /**
     * Active car state
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => true,
        ]);
    }

    /**
     * Inactive car state
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }

    /**
     * With specific driver
     */
    public function forDriver(User $driver): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $driver->id,
            'company_id' => $driver->company_id,
        ]);
    }

    /**
     * For specific company
     */
    public function forCompany(Company $company): static
    {
        return $this->state(fn (array $attributes) => [
            'company_id' => $company->id,
        ]);
    }

    /**
     * Light commercial vehicle (yüngül yük maşını)
     */
    public function lightCommercial(): static
    {
        $lightVehicles = [
            ['marka' => 'Mercedes-Benz', 'model' => 'Sprinter'],
            ['marka' => 'Ford', 'model' => 'Transit'],
            ['marka' => 'Hyundai', 'model' => 'Porter'],
            ['marka' => 'GAZ', 'model' => 'Gazelle'],
            ['marka' => 'Fiat', 'model' => 'Ducato'],
        ];

        $vehicle = fake()->randomElement($lightVehicles);

        return $this->state(fn (array $attributes) => [
            'marka' => $vehicle['marka'],
            'model' => $vehicle['model'],
            'empty_weight' => fake()->randomFloat(2, 1500, 2500),
        ]);
    }

    /**
     * Medium truck (orta yük maşını)
     */
    public function mediumTruck(): static
    {
        $mediumTrucks = [
            ['marka' => 'Isuzu', 'model' => 'NPR'],
            ['marka' => 'Hyundai', 'model' => 'HD78'],
            ['marka' => 'Iveco', 'model' => 'Eurocargo'],
            ['marka' => 'MAN', 'model' => 'TGL'],
        ];

        $truck = fake()->randomElement($mediumTrucks);

        return $this->state(fn (array $attributes) => [
            'marka' => $truck['marka'],
            'model' => $truck['model'],
            'empty_weight' => fake()->randomFloat(2, 2500, 4500),
        ]);
    }

    /**
     * Heavy truck (ağır yük maşını)
     */
    public function heavyTruck(): static
    {
        $heavyTrucks = [
            ['marka' => 'MAN', 'model' => 'TGX'],
            ['marka' => 'Mercedes-Benz', 'model' => 'Actros'],
            ['marka' => 'Volvo', 'model' => 'FH'],
            ['marka' => 'Scania', 'model' => 'R-Series'],
            ['marka' => 'KAMAZ', 'model' => '65115'],
        ];

        $truck = fake()->randomElement($heavyTrucks);

        return $this->state(fn (array $attributes) => [
            'marka' => $truck['marka'],
            'model' => $truck['model'],
            'empty_weight' => fake()->randomFloat(2, 4500, 8000),
        ]);
    }

    /**
     * Without license file
     */
    public function withoutLicense(): static
    {
        return $this->state(fn (array $attributes) => [
            'license_file' => null,
        ]);
    }

    /**
     * With license file
     */
    public function withLicense(): static
    {
        return $this->state(fn (array $attributes) => [
            'license_file' => 'licenses/license_' . fake()->uuid() . '.pdf',
        ]);
    }

    /**
     * Old vehicle (köhnə maşın)
     */
    public function old(): static
    {
        return $this->state(fn (array $attributes) => [
            'year' => fake()->numberBetween(2005, 2015),
            'note' => 'Köhnə avtomobil - texniki baxış tələb oluna bilər',
        ]);
    }

    /**
     * New vehicle (yeni maşın)
     */
    public function newVehicle(): static
    {
        return $this->state(fn (array $attributes) => [
            'year' => fake()->numberBetween(2020, 2024),
            'note' => null,
        ]);
    }
}
