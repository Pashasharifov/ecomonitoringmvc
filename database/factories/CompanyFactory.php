<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => Str::uuid()->toString(),
            'voen' => $this->generateVoen(),
            'legal_name' => fake()->company() . ' ' . fake()->randomElement(['MMC', 'ASC', 'QSC', 'KB']),
            'status' => fake()->boolean(85), // 85% aktiv
        ];
    }

    /**
     * Azərbaycan VÖEN generatoru (10 rəqəm)
     */
    private function generateVoen(): string
    {
        return fake()->unique()->numerify('##########');
    }

    /**
     * Active company state
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => true,
        ]);
    }

    /**
     * Inactive company state
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }

    /**
     * MMC (Məhdud Məsuliyyətli Cəmiyyət) company state
     */
    public function mmc(): static
    {
        return $this->state(fn (array $attributes) => [
            'legal_name' => fake()->company() . ' MMC',
        ]);
    }

    /**
     * ASC (Açıq Səhmdar Cəmiyyəti) company state
     */
    public function asc(): static
    {
        return $this->state(fn (array $attributes) => [
            'legal_name' => fake()->company() . ' ASC',
        ]);
    }

    /**
     * QSC (Qapalı Səhmdar Cəmiyyəti) company state
     */
    public function qsc(): static
    {
        return $this->state(fn (array $attributes) => [
            'legal_name' => fake()->company() . ' QSC',
        ]);
    }
}
