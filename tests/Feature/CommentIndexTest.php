<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;


class CommentIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_query_count_does_not_grow_with_comments(): void
    {
        $countOne = $this->queryCountFor(40);
        $countTwo = $this->queryCountFor(80);

        $this->assertSame($countOne, $countTwo);
    }

    private function queryCountFor(int $comments): int
    {
        $post = Post::factory()->create();
        Comment::factory($comments)->for($post)->create();
        DB::flushQueryLog();
        DB::enableQueryLog();
        $response = $this->get('/api/posts/' . $post->id . '/comments');
        $response->assertJsonCount($comments);
        return count(DB::getQueryLog());
    }
}
