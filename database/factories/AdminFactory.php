<?php

namespace Database\Factories;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdminFactory extends Factory
{
    protected $model = Admin::class;

    public function definition()
    {
        return [
            'firstname' => $this->faker->firstName,
            'lastname' => $this->faker->lastName,
            'mobile' => $this->faker->unique()->phoneNumber,
            'password' => 'password',
            'active' => true,
            'image' => $this->faker->imageUrl(640, 480, 'people'),
        ];
    }
}
