<?php

namespace Database\Factories;

use App\Models\QueueRun;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QueueRun>
 */
class QueueRunFactory extends Factory
{
    protected $model = QueueRun::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => 'pending',
            'message' => fake()->sentence(3),
            'started_at' => null,
            'finished_at' => null,
        ];
    }
}
