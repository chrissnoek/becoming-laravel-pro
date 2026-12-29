<?php

namespace Database\Seeders;

use App\Models\Channel;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::factory(10)->create();
        $channels = Channel::factory(10)->create();
        $posts = Post::factory(20)->recycle($users)->recycle($channels)->create();
        $comments = Comment::factory(40)->recycle($posts)->recycle($users)->create();


        foreach ($comments as $comment) {
            $replyTo = Comment::factory(3)->replyTo($comment)->recycle($users)->create();

            foreach ($replyTo as $reply) {
                Comment::factory()->replyTo($reply)->recycle($users)->create();
            }

            $usersLiked = $users->random(5);

            foreach ($usersLiked as $user) {
                Like::factory()->for($comment, 'likeable')->for($user)->create();
            }
        }

        foreach ($posts as $post) {
            $usersLiked = $users->random(5);

            foreach ($usersLiked as $user) {
                Like::factory()->for($post, 'likeable')->for($user)->create();
            }
        }
    }
}
