<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Order;
use App\Models\Organization;
use App\Models\Utilizer;
use App\Models\WasteType;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Əgər lazımi modellər yoxdursa, xəbərdarlıq ver
        if (Organization::count() === 0 || Utilizer::count() === 0 || Car::count() === 0) {
            $this->command->warn('Organization, Utilizer və ya Car yoxdur. Əvvəlcə digər seeder-ləri işə salın.');
            return;
        }

        if (WasteType::count() === 0) {
            $this->command->warn('WasteType yoxdur. Əvvəlcə WasteTypeSeeder işə salın.');
            return;
        }

        // Test sifarişləri
        $organization = Organization::first();
        $utilizer = Utilizer::first();
        $car = Car::first();

        if ($organization && $utilizer && $car) {
            // 1. Normal sifariş
            $order1 = Order::create([
                'organization_id' => $organization->id,
                'utilizer_id' => $utilizer->id,
                'car_id' => $car->id,
                'special_case' => false,
                'special_case_date' => null,
                'special_case_type' => null,
                'special_case_note' => null,
            ]);

            // Waste types əlavə et
            $order1->wasteTypes()->attach([
                1 => ['quantity' => 150.50, 'unit' => 'kg'],
                2 => ['quantity' => 2.5, 'unit' => 'ton'],
                3 => ['quantity' => 50, 'unit' => 'ədəd'],
            ]);

            // 2. Təcili sifariş
            $order2 = Order::create([
                'organization_id' => $organization->id,
                'utilizer_id' => $utilizer->id,
                'car_id' => $car->id,
                'special_case' => true,
                'special_case_date' => now()->addDays(2),
                'special_case_type' => 'Təcili sifariş',
                'special_case_note' => 'Təcili çatdırılma - prioritet yüksək',
            ]);

            $order2->wasteTypes()->attach([
                4 => ['quantity' => 500, 'unit' => 'kg'],
                5 => ['quantity' => 1.2, 'unit' => 'ton'],
            ]);

            // 3. Təhlükəli tullantı sifarişi
            $order3 = Order::create([
                'organization_id' => $organization->id,
                'utilizer_id' => $utilizer->id,
                'car_id' => $car->id,
                'special_case' => true,
                'special_case_date' => now()->addDays(5),
                'special_case_type' => 'Təhlükəli tullantı',
                'special_case_note' => 'Xüsusi təhlükəsizlik tədbirləri tələb olunur',
            ]);

            $order3->wasteTypes()->attach([
                6 => ['quantity' => 25.75, 'unit' => 'litr'],
                7 => ['quantity' => 100, 'unit' => 'kg'],
            ]);

            $this->command->info('✓ 3 test sifarişi waste types ilə yaradıldı.');
        }

        // Normal sifarişlər - 50
        $this->command->info('Normal sifarişlər yaradılır...');
        Order::factory()
            ->count(50)
            ->normal()
            ->create();

        // Təcili sifarişlər - 15
        $this->command->info('Təcili sifarişlər yaradılır...');
        Order::factory()
            ->count(15)
            ->urgent()
            ->create();

        // Təhlükəli tullantı sifarişləri - 10
        $this->command->info('Təhlükəli tullantı sifarişləri yaradılır...');
        Order::factory()
            ->count(10)
            ->hazardous()
            ->create();

        // Böyük həcmli sifarişlər - 12
        $this->command->info('Böyük həcmli sifarişlər yaradılır...');
        Order::factory()
            ->count(12)
            ->largeVolume()
            ->create();

        // Tibbi tullantı sifarişləri - 8
        $this->command->info('Tibbi tullantı sifarişləri yaradılır...');
        Order::factory()
            ->count(8)
            ->medicalWaste()
            ->create();

        // Gecə çatdırılma sifarişləri - 6
        $this->command->info('Gecə çatdırılma sifarişləri yaradılır...');
        Order::factory()
            ->count(6)
            ->nightDelivery()
            ->create();

        // Son 7 günün sifarişləri - 20
        $this->command->info('Son sifarişlər yaradılır...');
        Order::factory()
            ->count(20)
            ->recent()
            ->create();

        // Köhnə sifarişlər - 15
        $this->command->info('Köhnə sifarişlər yaradılır...');
        Order::factory()
            ->count(15)
            ->old()
            ->create();

        // Xüsusi hal sifarişləri (mixed) - 20
        $this->command->info('Xüsusi hal sifarişləri yaradılır...');
        Order::factory()
            ->count(20)
            ->specialCase()
            ->create();

        // Random sifarişlər - 30
        $this->command->info('Random sifarişlər yaradılır...');
        Order::factory()
            ->count(30)
            ->create();

        $totalOrders = Order::count();
        $this->command->info("✓ Toplam {$totalOrders} sifariş waste types ilə yaradıldı.");
    }
}
