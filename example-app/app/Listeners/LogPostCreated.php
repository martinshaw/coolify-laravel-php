<?php

namespace App\Listeners;

use App\Events\PostCreated;
use Illuminate\Support\Facades\Log;

class LogPostCreated
{
    public function handle(PostCreated $event): void
    {
        Log::info('post created', [
            'id' => $event->postId,
            'title' => $event->title,
        ]);
    }
}
