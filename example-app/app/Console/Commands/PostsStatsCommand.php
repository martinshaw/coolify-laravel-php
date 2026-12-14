<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class PostsStatsCommand extends Command
{
    protected $signature = 'posts:stats';

    protected $description = 'Print post counts for Coolify / ops checks';

    public function handle(): int
    {
        $total = Post::query()->count();
        $processed = Post::query()->whereNotNull('processed_at')->count();

        $this->info(sprintf(
            'posts total=%d processed=%d pending=%d',
            $total,
            $processed,
            $total - $processed,
        ));

        return self::SUCCESS;
    }
}
