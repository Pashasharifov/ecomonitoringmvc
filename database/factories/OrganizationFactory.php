<?php

namespace Database\Factories;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Organization>
 */
class OrganizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $coordinates = $this->getAzerbaijanCoordinates();

        return [
            'name' => $this->generateOrganizationName(),
            'address' => $this->generateAzerbaijanAddress(),
            'latitude' => $coordinates['latitude'],
            'longitude' => $coordinates['longitude'],
            'contact_full_name' => fake()->name(),
            'contact_position' => fake()->randomElement([
                'Direktor',
                'Müdir',
                'Anbar Müdiri',
                'Logistika Meneceri',
                'Satış Meneceri',
                'Baş Mütəxəssis',
                'İcraçı Direktor',
            ]),
            'contact_phone' => $this->generateAzerbaijanPhone(),
            'contact_email' => fake()->unique()->companyEmail(),
            'status' => fake()->boolean(90), // 90% aktiv
        ];
    }

    /**
     * Azərbaycan şirkət adları generatoru
     */
    private function generateOrganizationName(): string
    {
        $types = [
            'Ticarət Mərkəzi',
            'Marketlər Şəbəkəsi',
            'Supermarket',
            'Hipermarket',
            'Topdan Satış Mərkəzi',
            'Distribütor',
            'Anbar Kompleksi',
            'Logistika Mərkəzi',
            'Kafe Şəbəkəsi',
            'Restoran Şəbəkəsi',
        ];

        $prefixes = [
            'Azəri', 'Bakı', 'Xəzər', 'Qafqaz', 'Şərq',
            'Mərkəz', 'Premium', 'Grand', 'City', 'Metro'
        ];

        return fake()->randomElement($prefixes) . ' ' . fake()->randomElement($types);
    }

    /**
     * Azərbaycan ünvanları generatoru
     */
    private function generateAzerbaijanAddress(): string
    {
        $cities = [
            'Bakı', 'Gəncə', 'Sumqayıt', 'Mingəçevir',
            'Şirvan', 'Naxçıvan', 'Lənkəran', 'Şəki'
        ];

        $districts = [
            'Nəsimi', 'Yasamal', 'Nərimanov', 'Nizami',
            'Səbail', 'Xətai', 'Suraxanı', 'Binəqədi'
        ];

        $streets = [
            'Azadlıq', 'Nizami', 'Atatürk', 'Həsən Əliyev',
            '28 May', 'Mərdəkan', 'Koroğlu', 'Üzeyir Hacıbəyov'
        ];

        $city = fake()->randomElement($cities);
        $district = fake()->randomElement($districts);
        $street = fake()->randomElement($streets);
        $building = fake()->numberBetween(1, 150);

        return "{$city} şəh., {$district} r., {$street} küç., {$building}";
    }

    /**
     * Azərbaycan koordinatları generatoru
     * Bakı və ətraf bölgələr üçün
     */
    private function getAzerbaijanCoordinates(): array
    {
        // Bakı mərkəzi: 40.4093° N, 49.8671° E
        // Koordinatlar Bakı və ətraf bölgələri əhatə edir
        return [
            'latitude' => fake()->randomFloat(7, 40.3, 40.5), // Bakı ətrafı
            'longitude' => fake()->randomFloat(7, 49.7, 50.0),
        ];
    }

    /**
     * Azərbaycan telefon nömrəsi generatoru
     */
    private function generateAzerbaijanPhone(): string
    {
        $operators = ['50', '51', '55', '70', '77', '99'];
        $operator = fake()->randomElement($operators);
        $number = fake()->numerify('#######');

        return "+994{$operator}{$number}";
    }

    /**
     * Active organization state
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => true,
        ]);
    }

    /**
     * Inactive organization state
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }

    /**
     * Without coordinates
     */
    public function withoutCoordinates(): static
    {
        return $this->state(fn (array $attributes) => [
            'latitude' => null,
            'longitude' => null,
        ]);
    }

    /**
     * Bakı mərkəzində
     */
    public function inBakuCenter(): static
    {
        return $this->state(fn (array $attributes) => [
            'latitude' => fake()->randomFloat(7, 40.37, 40.42),
            'longitude' => fake()->randomFloat(7, 49.83, 49.88),
            'address' => $this->generateBakuCenterAddress(),
        ]);
    }

    /**
     * Bakı mərkəz ünvanı
     */
    private function generateBakuCenterAddress(): string
    {
        $districts = ['Nəsimi', 'Yasamal', 'Səbail', 'Nizami'];
        $streets = ['Nizami', 'Atatürk', 'Azadlıq', '28 May'];

        return sprintf(
            'Bakı şəh., %s r., %s küç., %d',
            fake()->randomElement($districts),
            fake()->randomElement($streets),
            fake()->numberBetween(1, 100)
        );
    }

    /**
     * Supermarket type
     */
    public function supermarket(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement([
                    'Bravo Supermarket',
                    'Araz Supermarket',
                    'Bazarstore',
                    'Green Market',
                    'Fresh Market',
                ]) . ' - ' . fake()->randomElement(['Filial 1', 'Filial 2', 'Mərkəz', 'Yasamal', 'Nəsimi']),
        ]);
    }

    /**
     * Restaurant type
     */
    public function restaurant(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement([
                    'Məşhur Restoran',
                    'Qala Restoran',
                    'Şəhər Restoranı',
                    'Milli Mətbəx',
                    'Fast Food',
                ]) . ' - ' . fake()->randomElement(['Mərkəz', '28 Mall', 'Port Baku', 'Gənclik Mall']),
            'contact_position' => fake()->randomElement([
                'Restoran Meneceri',
                'Baş Aşpaz',
                'Direktor',
                'Administrator',
            ]),
        ]);
    }

    /**
     * Warehouse type
     */
    public function warehouse(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Anbar Kompleksi - ' . fake()->randomElement([
                    'Binəqədi',
                    'Xırdalan',
                    'Mərdəkan',
                    'Pirallahı',
                ]),
            'contact_position' => 'Anbar Müdiri',
        ]);
    }
}
