<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\TransmittalModel;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TransmittalModel>
 */
class TransmittalModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'transmittal_number' => 'TR-' . date('Y') . '-' . str_pad($this->faker->unique()->numberBetween(2, 999), 3, '0', STR_PAD_LEFT),
            'transmittal_date' => Carbon::now()->format('Y-m-d'),
            'prepared_by' => $this->faker->name(),
            'notes' => $this->faker->sentence(),
            'total_amount' => $this->faker->randomFloat(2, 1000, 50000),
            'unprinted_request_count' => $this->faker->numberBetween(0, 5),
            'printed_request_count' => $this->faker->numberBetween(0, 5),
            'is_printed' => $this->faker->boolean(),
            'printed_at' => $this->faker->optional()->dateTime(),
        ];
    }
}
