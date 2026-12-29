<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Comment;
use App\Models\User;
use App\Models\Post;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'content' => fake()->paragraph(),
            'user_id' => User::factory(),
            'post_id' => Post::factory(),
            'root_comment_id' => null,
            'reply_to_id' => null,
        ];
    }

    public function replyTo(Comment $comment): static
    {
        return $this->state([
            'post_id' => $comment->post_id,
            'root_comment_id' => $comment->root_comment_id ?? $comment->id,
            'reply_to_id' => $comment->id,
        ]);
    }
}
