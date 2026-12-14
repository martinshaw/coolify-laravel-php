<?php

use App\Models\Post;

test('posts stats command prints counts', function () {
    Post::factory()->count(2)->create(['processed_at' => null]);
    Post::factory()->processed()->create();

    $this->artisan('posts:stats')
        ->expectsOutputToContain('posts total=3 processed=1 pending=2')
        ->assertSuccessful();
});
