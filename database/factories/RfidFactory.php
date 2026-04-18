<?php

namespace Database\Factories;

use App\Models\Rfid;
use Illuminate\Database\Eloquent\Factories\Factory;

class RfidFactory extends Factory
{
    protected $model = Rfid::class;

    public function definition(): array
    {
        return [
            'rfid_code' => strtoupper($this->faker->bothify('RFID-####')),
        ];
    }
}
