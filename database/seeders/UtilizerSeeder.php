<?php

namespace Database\Seeders;

use App\Models\Utilizer;
use Illuminate\Database\Seeder;

class UtilizerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Test utilizer-lər
        $testUtilizers = [
            [
                'name' => 'Yaşıl Utilizasiya Zavodu - Bakı',
                'address' => 'Bakı şəh., Pirallahı Sənaye Məhəlləsi, 5',
                'latitude' => 40.4582,
                'longitude' => 50.0451,
                'contact_full_name' => 'Elçin Məmmədov',
                'contact_position' => 'Texniki Direktor',
                'contact_phone' => '+994501234567',
                'contact_email' => 'elchin@yasil-utilizer.az',
                'status' => true,
            ],
            [
                'name' => 'Sumqayıt Kimyəvi Tullantı Mərkəzi',
                'address' => 'Sumqayıt şəh., Kimya Sənayesi Zonası, 12',
                'latitude' => 40.5892,
                'longitude' => 49.6515,
                'contact_full_name' => 'Günel Həsənova',
                'contact_position' => 'Ekoloji Mütəxəssis',
                'contact_phone' => '+994553456789',
                'contact_email' => 'gunel@sumqayit-waste.az',
                'status' => true,
            ],
            [
                'name' => 'Təkrar Emal Mərkəzi - Bakı',
                'address' => 'Bakı şəh., Binəqədi r., Sənaye Parkı, 8',
                'latitude' => 40.4554,
                'longitude' => 49.8370,
                'contact_full_name' => 'Rəşad Quliyev',
                'contact_position' => 'Emal Müdiri',
                'contact_phone' => '+994707654321',
                'contact_email' => 'rashad@recycling-baku.az',
                'status' => true,
            ],
            [
                'name' => 'Eko Tullantı İdarəetmə - Gəncə',
                'address' => 'Gəncə şəh., Sənaye Məhəlləsi, 15',
                'latitude' => 40.6828,
                'longitude' => 46.3606,
                'contact_full_name' => 'Aytən İsmayılova',
                'contact_position' => 'Əməliyyat Meneceri',
                'contact_phone' => '+994995551234',
                'contact_email' => 'ayten@eko-ganja.az',
                'status' => true,
            ],
            [
                'name' => 'Bio Kompost Zavodu - Mingəçevir',
                'address' => 'Mingəçevir şəh., Kənd Təsərrüfatı Zonası, 3',
                'latitude' => 40.7703,
                'longitude' => 47.0495,
                'contact_full_name' => 'Murad Əliyev',
                'contact_position' => 'Biotexnoloq',
                'contact_phone' => '+994501112233',
                'contact_email' => 'murad@biocompost.az',
                'status' => true,
            ],
            [
                'name' => 'Köhnə Utilizator - Qeyri-aktiv',
                'address' => 'Bakı şəh., Suraxanı r., Köhnə Sənaye Sahəsi, 20',
                'latitude' => 40.4254,
                'longitude' => 50.0070,
                'contact_full_name' => 'Vüqar Məhəmmədov',
                'contact_position' => 'Müdir',
                'contact_phone' => '+994509998877',
                'contact_email' => 'vugar@old-utilizer.az',
                'status' => false, // Qeyri-aktiv
            ],
        ];

        foreach ($testUtilizers as $utilizer) {
            Utilizer::create($utilizer);
        }

        // Təkrar emal mərkəzləri - 12
        Utilizer::factory()
            ->count(12)
            ->recyclingCenter()
            ->active()
            ->create();

        // Tullantı idarəetmə mərkəzləri - 10
        Utilizer::factory()
            ->count(10)
            ->wasteManagement()
            ->active()
            ->create();

        // Təhlükəli tullantı mərkəzləri - 6
        Utilizer::factory()
            ->count(6)
            ->hazardousWaste()
            ->active()
            ->create();

        // Bio tullantı mərkəzləri - 8
        Utilizer::factory()
            ->count(8)
            ->bioWaste()
            ->active()
            ->create();

        // Bakı sənaye zonasında - 10
        Utilizer::factory()
            ->count(10)
            ->inBakuIndustrial()
            ->active()
            ->create();

        // Sumqayıt mərkəzləri - 8
        Utilizer::factory()
            ->count(8)
            ->inSumqayit()
            ->active()
            ->create();

        // Koordinatsız utilizer-lər - 4
        Utilizer::factory()
            ->count(4)
            ->withoutCoordinates()
            ->create();

        // Qeyri-aktiv utilizer-lər - 7
        Utilizer::factory()
            ->count(7)
            ->inactive()
            ->create();

        // Random utilizer-lər - 10
        Utilizer::factory()
            ->count(10)
            ->create();
    }
}
