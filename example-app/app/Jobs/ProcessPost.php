<?php

namespace App\Jobs;

use App\Events\PostProcessed;
use App\Models\Post;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessPost implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $postId,
    ) {}

    public function handle(): void
    {
        $post = Post::query()->findOrFail($this->postId);
        $post->processed_at = now();
        $post->save();

        PostProcessed::dispatch($post->id);
    }
}
