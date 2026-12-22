<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProviderModel>
 */
class ProviderModelFactory extends Factory
{
    // ================================
    // definition() — LEGACY tipos de servicio: Poligrafia, Visita Domiciliaria
    // ================================
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $services = ['Poligrafia' => 15000, 'Visita Domiciliaria' => 45000];
        return [
            'type' => $this->faker->randomElement(['cc','ce','nit','pp','ppt','pep']),
            'identification_number' =>$this->faker->randomNumber(8, true),
            'name' => $this->faker->company(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'country' => fake()->country(),
            'city' => $this->faker->city(),
            'services' => $this->faker->randomElements($services, rand(1, 2)),
            'arl' => $this->faker->randomElement(['SI', 'NO', 'No Aplica']),
            'price_polygraphy' => $this->faker->numberBetween(100000, 500000),
            'price_visit' => $this->faker->numberBetween(50000, 200000),
            'contract' => $this->faker->url(),
            'status' => $this->faker->randomElement(['1', '0']),
        ];
    // ================================
    // FIN definition() — LEGACY
    // ================================
    }
}
