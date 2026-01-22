<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Test şirkətləri
        $testCompanies = [
            [
                'uuid' => Str::uuid()->toString(),
                'voen' => '1234567890',
                'legal_name' => 'Test Logistics MMC',
                'status' => true,
            ],
            [
                'uuid' => Str::uuid()->toString(),
                'voen' => '0987654321',
                'legal_name' => 'Express Cargo ASC',
                'status' => true,
            ],
            [
                'uuid' => Str::uuid()->toString(),
                'voen' => '1122334455',
                'legal_name' => 'Fast Transport QSC',
                'status' => true,
            ],
            [
                'uuid' => Str::uuid()->toString(),
                'voen' => '5544332211',
                'legal_name' => 'Global Shipping MMC',
                'status' => false, // Qeyri-aktiv
            ],
        ];

        foreach ($testCompanies as $company) {
            Company::create($company);
        }

        // Random MMC şirkətləri - 15
        Company::factory()
            ->count(15)
            ->mmc()
            ->active()
            ->create();

        // Random ASC şirkətləri - 10
        Company::factory()
            ->count(10)
            ->asc()
            ->active()
            ->create();

        // Random QSC şirkətləri - 8
        Company::factory()
            ->count(8)
            ->qsc()
            ->active()
            ->create();

        // Random qeyri-aktiv şirkətlər - 7
        Company::factory()
            ->count(7)
            ->inactive()
            ->create();

        // Mixed random companies - 10
        Company::factory()
            ->count(10)
            ->create();
    }
}
