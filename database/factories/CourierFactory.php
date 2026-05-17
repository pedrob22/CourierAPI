<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourierFactory extends Factory
{
    protected $model = Courier::class;

    public function definition()
    {
        return [
            'code' => strtoupper($this->faker->bothify('CR###??')),
            'name' => $this->faker->name(),
            'level' => $this->faker->numberBetween(1, 5),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'vehicle_type' => $this->faker->randomElement(['Motorcycle', 'Car', 'Van']),
            'plate_number' => strtoupper($this->faker->bothify('B #### ???')),
            'address' => $this->faker->address(),
            'registered_at' => $this->faker->date(),
            'is_active' => $this->faker->boolean(),
            'notes' => $this->faker->sentence(),
        ];
    }
}
