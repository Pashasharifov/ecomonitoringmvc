<?php

namespace Database\Factories;

use App\Models\Utilizer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Utilizer>
 */
class UtilizerFactory extends Factory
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
            'name' => $this->generateUtilizerName(),
            'address' => $this->generateAzerbaijanAddress(),
            'latitude' => $coordinates['latitude'],
            'longitude' => $coordinates['longitude'],
            'contact_full_name' => fake()->name(),
            'contact_position' => fake()->randomElement([
                'Əməliyyat Meneceri',
                'Texniki Direktor',
                'Texnoloq',
                'Mütəxəssis',
                'Baş Mühəndis',
                'İstehsalat Müdiri',
                'Ekoloji Mütəxəssis',
            ]),
            'contact_phone' => $this->generateAzerbaijanPhone(),
            'contact_email' => fake()->unique()->companyEmail(),
            'status' => fake()->boolean(85), // 85% aktiv
        ];
    }

    /**
     * Utilizer (tullantıların utilizasiyası) müəssisə adları generatoru
     */
    private function generateUtilizerName(): string
    {
        $types = [
            'Utilizasiya Zavodu',
            'Emal Mərkəzi',
            'Tullantı İdarəetmə Mərkəzi',
            'Dövr Təsərrüfatı',
            'Təkrar Emal Zavodu',
            'Ekologiya Mərkəzi',
            'Utilizator',
            'Ekoloji Xidmət',
        ];

        $prefixes = [
            'Yaşıl', 'Eko', 'Təmiz', 'Bio', 'Çevrə',
            'Azərbaycan', 'Bakı', 'Dövr', 'Təkrar', 'Modern'
        ];

        return fake()->randomElement($prefixes) . ' ' . fake()->randomElement($types);
    }

    /**
     * Azərbaycan ünvanları generatoru (sənaye bölgələri üçün)
     */
    private function generateAzerbaijanAddress(): string
    {
        $cities = [
            'Bakı', 'Sumqayıt', 'Gəncə', 'Mingəçevir',
            'Şirvan', 'Lənkəran'
        ];

        $industrialZones = [
            'Sənaye Məhəlləsi',
            'İstehsalat Sahəsi',
            'Texnoparkı',
            'Kimya Sənayesi Zonası',
            'Dəmiryolu Stansiyası Yaxınlığı',
            'Sənaye Parkı',
        ];

        $city = fake()->randomElement($cities);
        $zone = fake()->randomElement($industrialZones);
        $building = fake()->numberBetween(1, 50);

        return "{$city} şəh., {$zone}, {$building}";
    }

    /**
     * Azərbaycan koordinatları generatoru
     * Sənaye bölgələri üçün
     */
    private function getAzerbaijanCoordinates(): array
    {
        // Bakı sənaye bölgələri və ətraf regionlar
        return [
            'latitude' => fake()->randomFloat(7, 40.2, 40.6),
            'longitude' => fake()->randomFloat(7, 49.6, 50.2),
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
     * Active utilizer state
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => true,
        ]);
    }

    /**
     * Inactive utilizer state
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
     * Bakı sənaye zonasında
     */
    public function inBakuIndustrial(): static
    {
        return $this->state(fn (array $attributes) => [
            'latitude' => fake()->randomFloat(7, 40.42, 40.48),
            'longitude' => fake()->randomFloat(7, 49.95, 50.10),
            'address' => 'Bakı şəh., Pirallahı Sənaye Məhəlləsi, ' . fake()->numberBetween(1, 30),
        ]);
    }

    /**
     * Sumqayıt sənaye zonasında
     */
    public function inSumqayit(): static
    {
        return $this->state(fn (array $attributes) => [
            'latitude' => fake()->randomFloat(7, 40.58, 40.60),
            'longitude' => fake()->randomFloat(7, 49.62, 49.67),
            'address' => 'Sumqayıt şəh., Kimya Sənayesi Zonası, ' . fake()->numberBetween(1, 25),
            'name' => 'Sumqayıt ' . fake()->randomElement([
                    'Utilizasiya Zavodu',
                    'Emal Mərkəzi',
                    'Kimyəvi Tullantı Mərkəzi',
                ]),
        ]);
    }

    /**
     * Recycling center (təkrar emal)
     */
    public function recyclingCenter(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement([
                    'Təkrar Emal Mərkəzi',
                    'Dövr Təsərrüfatı',
                    'Plastik Emal Zavodu',
                    'Kağız Emal Müəssisəsi',
                    'Metal Emal Mərkəzi',
                ]) . ' - ' . fake()->randomElement(['Bakı', 'Sumqayıt', 'Gəncə']),
            'contact_position' => 'Emal Müdiri',
        ]);
    }

    /**
     * Waste management center (tullantı idarəetməsi)
     */
    public function wasteManagement(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Tullantı İdarəetmə Mərkəzi - ' . fake()->randomElement([
                    'Mərkəzi',
                    'Şimal Zonası',
                    'Cənub Zonası',
                    'Şərq Zonası',
                ]),
            'contact_position' => 'Əməliyyat Meneceri',
        ]);
    }

    /**
     * Hazardous waste facility (təhlükəli tullantılar)
     */
    public function hazardousWaste(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Təhlükəli Tullantı Utilizasiya Mərkəzi - ' . fake()->randomElement([
                    'Bakı',
                    'Sumqayıt',
                    'Gəncə',
                ]),
            'contact_position' => fake()->randomElement([
                'Texniki Direktor',
                'Təhlükəsizlik Meneceri',
                'Ekoloji Mütəxəssis',
            ]),
        ]);
    }

    /**
     * Biowaste facility (bio tullantılar)
     */
    public function bioWaste(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement([
                'Bio Tullantı Emal Mərkəzi',
                'Üzvi Tullantı Zavodu',
                'Kompost Zavodu',
                'Bioloji Emal Mərkəzi',
            ]),
            'contact_position' => 'Biotexnoloq',
        ]);
    }
}
