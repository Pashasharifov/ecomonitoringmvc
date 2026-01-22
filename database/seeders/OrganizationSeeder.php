<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Test organizasiyaları
        $testOrganizations = [
            [
                'name' => 'Bravo Supermarket - Nəsimi Filialı',
                'address' => 'Bakı şəh., Nəsimi r., Azadlıq prospekti, 15',
                'latitude' => 40.3954,
                'longitude' => 49.8459,
                'contact_full_name' => 'Əli Məmmədov',
                'contact_position' => 'Filial Müdiri',
                'contact_phone' => '+994501234567',
                'contact_email' => 'ali.mammadov@bravo.az',
                'status' => true,
            ],
            [
                'name' => 'Port Baku Mall - Mərkəzi Anbar',
                'address' => 'Bakı şəh., Səbail r., Neftçilər prospekti, 153',
                'latitude' => 40.3629,
                'longitude' => 49.8359,
                'contact_full_name' => 'Leyla Həsənova',
                'contact_position' => 'Anbar Müdiri',
                'contact_phone' => '+994553456789',
                'contact_email' => 'leyla.hasanova@portbaku.az',
                'status' => true,
            ],
            [
                'name' => 'Gənclik Mall',
                'address' => 'Bakı şəh., Nərimanov r., Həsən Əliyev küç., 89',
                'latitude' => 40.3876,
                'longitude' => 49.8462,
                'contact_full_name' => 'Rəşad İbrahimov',
                'contact_position' => 'Logistika Meneceri',
                'contact_phone' => '+994707654321',
                'contact_email' => 'rashad@genclikmall.az',
                'status' => true,
            ],
            [
                'name' => 'Binəqədi Topdan Satış Mərkəzi',
                'address' => 'Bakı şəh., Binəqədi r., Ənvər Əhmədov küç., 45',
                'latitude' => 40.4554,
                'longitude' => 49.8370,
                'contact_full_name' => 'Nigar Əliyeva',
                'contact_position' => 'Direktor',
                'contact_phone' => '+994995551234',
                'contact_email' => 'nigar@binagadi-wholesale.az',
                'status' => true,
            ],
            [
                'name' => 'Köhnə Anbar - Qeyri-aktiv',
                'address' => 'Bakı şəh., Suraxanı r., Yeni məhəllə, 12',
                'latitude' => 40.4254,
                'longitude' => 50.0070,
                'contact_full_name' => 'Elvin Quliyev',
                'contact_position' => 'Müdir',
                'contact_phone' => '+994501112233',
                'contact_email' => 'elvin@old-warehouse.az',
                'status' => false, // Qeyri-aktiv
            ],
        ];

        foreach ($testOrganizations as $org) {
            Organization::create($org);
        }

        // Supermarketlər - 20
        Organization::factory()
            ->count(20)
            ->supermarket()
            ->active()
            ->create();

        // Restoranlar - 15
        Organization::factory()
            ->count(15)
            ->restaurant()
            ->active()
            ->create();

        // Anbarlar - 10
        Organization::factory()
            ->count(10)
            ->warehouse()
            ->active()
            ->create();

        // Bakı mərkəzində organizasiyalar - 12
        Organization::factory()
            ->count(12)
            ->inBakuCenter()
            ->active()
            ->create();

        // Koordinatsız organizasiyalar - 5
        Organization::factory()
            ->count(5)
            ->withoutCoordinates()
            ->create();

        // Qeyri-aktiv organizasiyalar - 8
        Organization::factory()
            ->count(8)
            ->inactive()
            ->create();

        // Random organizasiyalar - 15
        Organization::factory()
            ->count(15)
            ->create();
    }
}
