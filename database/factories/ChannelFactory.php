<?php

namespace Database\Factories;

use App\Models\Channel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Channel>
 */
class ChannelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $slug = fake()->unique()->slug(3);
        $title = Str::of($slug)->replace('-', ' ')->ucfirst()->toString();

        return [
            'name' => $title,
            'slug' => $slug,
            'description' => fake()->paragraph(),
        ];
    }
}
