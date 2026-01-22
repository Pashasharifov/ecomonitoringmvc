<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Order;
use App\Models\Organization;
use App\Models\Utilizer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isSpecialCase = fake()->boolean(15); // 15% xüsusi hal

        return [
            'organization_id' => Organization::factory(),
            'utilizer_id' => Utilizer::factory(),
            'car_id' => Car::factory(),
            'special_case' => $isSpecialCase,
            'special_case_date' => $isSpecialCase ? fake()->dateTimeBetween('-30 days', '+30 days') : null,
            'special_case_type' => $isSpecialCase ? $this->getSpecialCaseType() : null,
            'special_case_note' => $isSpecialCase ? $this->getSpecialCaseNote() : null,
        ];
    }

    /**
     * Xüsusi hal tipləri
     */
    private function getSpecialCaseType(): string
    {
        $types = [
            'Təcili sifariş',
            'Böyük həcmli yük',
            'Təhlükəli tullantı',
            'Gecə çatdırılması',
            'Xüsusi icazə tələb olunur',
            'VIP müştəri',
            'Təkrar çatdırılma',
            'Qeyri-standart tullantı',
            'Karantin materialı',
            'Kimyəvi tullantı',
            'Tibbi tullantı',
            'Iri qabaritli tullantı',
            'Refrigerator tələb olunan',
            'Xüsusi qablaşdırma lazımdır',
        ];

        return fake()->randomElement($types);
    }

    /**
     * Xüsusi hal qeydi
     */
    private function getSpecialCaseNote(): string
    {
        $notes = [
            'Müştəri xüsusi qablaşdırma tələb edir',
            'Təhlükəsizlik sertifikatı yoxlanılmalıdır',
            'Əlavə sürücü lazım ola bilər',
            'Yükün çəkisi standartdan çoxdur',
            'Müştəri ilə əlavə əlaqə saxlanılmalıdır',
            'Gömrük sənədləri hazırlanmalıdır',
            'Xüsusi avadanlıq lazımdır',
            'Təcili çatdırılma - prioritet yüksək',
            'İşçi təhlükəsizliyi tədbirləri görülməlidir',
            'Temperatur nəzarəti tələb olunur',
            'Ətraf mühit icazəsi yoxlanılmalıdır',
            'Müştəri yerləşmə yeri çətin əlçatandır',
        ];

        return fake()->randomElement($notes);
    }

    /**
     * Normal order (xüsusi hal deyil)
     */
    public function normal(): static
    {
        return $this->state(fn (array $attributes) => [
            'special_case' => false,
            'special_case_date' => null,
            'special_case_type' => null,
            'special_case_note' => null,
        ]);
    }

    /**
     * Special case order
     */
    public function specialCase(): static
    {
        return $this->state(fn (array $attributes) => [
            'special_case' => true,
            'special_case_date' => fake()->dateTimeBetween('-7 days', '+14 days'),
            'special_case_type' => $this->getSpecialCaseType(),
            'special_case_note' => $this->getSpecialCaseNote(),
        ]);
    }

    /**
     * Urgent order (təcili sifariş)
     */
    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'special_case' => true,
            'special_case_date' => fake()->dateTimeBetween('now', '+3 days'),
            'special_case_type' => 'Təcili sifariş',
            'special_case_note' => 'Təcili çatdırılma tələb olunur - prioritet yüksək',
        ]);
    }

    /**
     * Hazardous waste order (təhlükəli tullantı)
     */
    public function hazardous(): static
    {
        return $this->state(fn (array $attributes) => [
            'special_case' => true,
            'special_case_date' => fake()->dateTimeBetween('+1 day', '+7 days'),
            'special_case_type' => 'Təhlükəli tullantı',
            'special_case_note' => 'Təhlükəli material - xüsusi təhlükəsizlik tədbirləri tələb olunur',
        ]);
    }

    /**
     * Large volume order (böyük həcm)
     */
    public function largeVolume(): static
    {
        return $this->state(fn (array $attributes) => [
            'special_case' => true,
            'special_case_date' => fake()->dateTimeBetween('+2 days', '+14 days'),
            'special_case_type' => 'Böyük həcmli yük',
            'special_case_note' => 'Standartdan çox yük - əlavə nəqliyyat vasitəsi lazım ola bilər',
        ]);
    }

    /**
     * Medical waste order (tibbi tullantı)
     */
    public function medicalWaste(): static
    {
        return $this->state(fn (array $attributes) => [
            'special_case' => true,
            'special_case_date' => fake()->dateTimeBetween('now', '+5 days'),
            'special_case_type' => 'Tibbi tullantı',
            'special_case_note' => 'Tibbi tullantı - sterilizasiya və xüsusi qablaşdırma tələb olunur',
        ]);
    }

    /**
     * Night delivery order (gecə çatdırılması)
     */
    public function nightDelivery(): static
    {
        return $this->state(fn (array $attributes) => [
            'special_case' => true,
            'special_case_date' => fake()->dateTimeBetween('+1 day', '+10 days'),
            'special_case_type' => 'Gecə çatdırılması',
            'special_case_note' => 'Gecə saatlarında çatdırılma - 22:00-06:00 arası',
        ]);
    }

    /**
     * For specific organization
     */
    public function forOrganization(Organization $organization): static
    {
        return $this->state(fn (array $attributes) => [
            'organization_id' => $organization->id,
        ]);
    }

    /**
     * For specific utilizer
     */
    public function forUtilizer(Utilizer $utilizer): static
    {
        return $this->state(fn (array $attributes) => [
            'utilizer_id' => $utilizer->id,
        ]);
    }

    /**
     * For specific car
     */
    public function forCar(Car $car): static
    {
        return $this->state(fn (array $attributes) => [
            'car_id' => $car->id,
        ]);
    }

    /**
     * Recent order (son 7 gün)
     */
    public function recent(): static
    {
        return $this->state(fn (array $attributes) => [
            'created_at' => fake()->dateTimeBetween('-7 days', 'now'),
        ]);
    }

    /**
     * Old order (köhnə sifarişlər)
     */
    public function old(): static
    {
        return $this->state(fn (array $attributes) => [
            'created_at' => fake()->dateTimeBetween('-6 months', '-1 month'),
        ]);
    }

    /**
     * Configure the model factory after creation
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Order $order) {
            // Order yaradıldıqdan sonra avtomatik waste types əlavə et
            $wasteTypeClass = \App\Models\WasteType::class;

            if (class_exists($wasteTypeClass) && $wasteTypeClass::count() > 0) {
                $wasteTypes = $wasteTypeClass::inRandomOrder()
                    ->limit(fake()->numberBetween(1, 4))
                    ->get();

                foreach ($wasteTypes as $wasteType) {
                    $order->wasteTypes()->attach($wasteType->id, [
                        'quantity' => fake()->randomFloat(2, 10, 1000),
                        'unit' => fake()->randomElement(['kg', 'ton', 'ədəd', 'm³', 'litr']),
                    ]);
                }
            }
        });
    }
}
