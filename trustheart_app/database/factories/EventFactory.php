<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'tenant_id' => null,
            'host_id' => User::factory(),
            'title' => 'Singles Mixer — Nairobi',
            'description' => 'A relaxed evening mixer for meaningful connections.',
            'type' => 'in_person',
            'category' => 'mixer',
            'venue' => 'The Greenhouse, Ngong Road',
            'city' => 'Nairobi',
            'country' => 'KE',
            'starts_at' => now()->addWeek(),
            'ends_at' => now()->addWeek()->addHours(3),
            'capacity' => 50,
            'privacy' => 'public',
            'status' => 'draft',
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => 'published']);
    }

    public function online(): static
    {
        return $this->state(fn () => ['type' => 'online', 'venue' => null]);
    }

    public function full(): static
    {
        return $this->state(fn () => ['capacity' => 1]);
    }
}
