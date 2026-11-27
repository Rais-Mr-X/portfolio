<?php

namespace Database\Factories;

use App\Enums\TypeContactCrm;
use App\Models\ContactCrm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactCrm>
 */
class ContactCrmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => TypeContactCrm::Prospect,
            'nom' => fake()->name(),
            'organisation' => fake()->company(),
            'email' => fake()->safeEmail(),
            'telephone' => '243900000000',
        ];
    }
}
