<?php

namespace Database\Factories;

use App\Models\WasteType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WasteType>
 */
class WasteTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->generateWasteTypeName(),
            'status' => fake()->boolean(90), // 90% aktiv
        ];
    }

    /**
     * Tullantı növləri generatoru
     */
    private function generateWasteTypeName(): string
    {
        $wasteTypes = [
            // Plastik tullantılar
            'PET plastik',
            'HDPE plastik',
            'PVC plastik',
            'LDPE plastik',
            'PP plastik',
            'PS plastik',
            'Qarışıq plastik',
            'Plastik şüşələr',
            'Plastik qablar',
            'Plastik torbalar',

            // Kağız və karton
            'Kağız',
            'Karton',
            'Qəzet',
            'Jurnal',
            'Ofis kağızı',
            'Karton qutular',
            'Dalğalı karton',

            // Şüşə
            'Şüşə şüşələr',
            'Rəngli şüşə',
            'Ağ şüşə',
            'Yaşıl şüşə',
            'Qəhvəyi şüşə',
            'Düz şüşə',

            // Metal
            'Dəmir',
            'Alüminium',
            'Mis',
            'Polad',
            'Qara metal',
            'Rəngli metal',
            'Metal qutular',
            'Alüminium bankalar',

            // Üzvi tullantılar
            'Qida tullantıları',
            'Bitki tullantıları',
            'Bağ tullantıları',
            'Mətbəx tullantıları',
            'Meyvə-tərəvəz tullantıları',
            'Kompost materialı',

            // Elektronika
            'E-tullantı',
            'Kompüter hissələri',
            'Telefon və planşetlər',
            'Batareyalar',
            'Akkumulyatorlar',
            'Lampalar',
            'Elektrik cihazları',

            // Tikinti tullantıları
            'Tikinti materialları',
            'Beton',
            'Kərpic',
            'Ağac tullantıları',
            'Gips',
            'Keramika',

            // Tekstil
            'Tekstil tullantıları',
            'Köhnə geyim',
            'Parça qalıqları',
            'Paltar və ayaqqabı',

            // Təhlükəli tullantılar
            'Kimyəvi maddələr',
            'Zəhərli maddələr',
            'Yağlar',
            'Boya və laklar',
            'Pestisidlər',
            'Aerozollar',
            'Tibbi tullantılar',

            // Digər
            'Qarışıq tullantılar',
            'Məişət tullantıları',
            'Təkrar emal olunmayan tullantılar',
            'Xüsusi tullantılar',
        ];

        return fake()->unique()->randomElement($wasteTypes);
    }

    /**
     * Active waste type state
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => true,
        ]);
    }

    /**
     * Inactive waste type state
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }

    /**
     * Plastic waste type
     */
    public function plastic(): static
    {
        $plasticTypes = [
            'PET plastik',
            'HDPE plastik',
            'PVC plastik',
            'LDPE plastik',
            'PP plastik',
            'PS plastik',
            'Plastik şüşələr',
            'Plastik qablar',
        ];

        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement($plasticTypes),
        ]);
    }

    /**
     * Paper waste type
     */
    public function paper(): static
    {
        $paperTypes = [
            'Kağız',
            'Karton',
            'Qəzet',
            'Jurnal',
            'Ofis kağızı',
            'Karton qutular',
        ];

        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement($paperTypes),
        ]);
    }

    /**
     * Glass waste type
     */
    public function glass(): static
    {
        $glassTypes = [
            'Şüşə şüşələr',
            'Rəngli şüşə',
            'Ağ şüşə',
            'Yaşıl şüşə',
            'Qəhvəyi şüşə',
        ];

        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement($glassTypes),
        ]);
    }

    /**
     * Metal waste type
     */
    public function metal(): static
    {
        $metalTypes = [
            'Dəmir',
            'Alüminium',
            'Mis',
            'Polad',
            'Metal qutular',
            'Alüminium bankalar',
        ];

        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement($metalTypes),
        ]);
    }

    /**
     * Organic waste type
     */
    public function organic(): static
    {
        $organicTypes = [
            'Qida tullantıları',
            'Bitki tullantıları',
            'Bağ tullantıları',
            'Mətbəx tullantıları',
            'Meyvə-tərəvəz tullantıları',
        ];

        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement($organicTypes),
        ]);
    }

    /**
     * Electronic waste type
     */
    public function electronic(): static
    {
        $electronicTypes = [
            'E-tullantı',
            'Kompüter hissələri',
            'Telefon və planşetlər',
            'Batareyalar',
            'Elektrik cihazları',
        ];

        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement($electronicTypes),
        ]);
    }

    /**
     * Hazardous waste type
     */
    public function hazardous(): static
    {
        $hazardousTypes = [
            'Kimyəvi maddələr',
            'Zəhərli maddələr',
            'Yağlar',
            'Boya və laklar',
            'Pestisidlər',
            'Tibbi tullantılar',
        ];

        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement($hazardousTypes),
        ]);
    }

    /**
     * Construction waste type
     */
    public function construction(): static
    {
        $constructionTypes = [
            'Tikinti materialları',
            'Beton',
            'Kərpic',
            'Ağac tullantıları',
            'Gips',
        ];

        return $this->state(fn (array $attributes) => [
            'name' => fake()->randomElement($constructionTypes),
        ]);
    }
}
