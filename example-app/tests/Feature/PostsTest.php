<?php

use App\Events\PostCreated;
use App\Events\PostProcessed;
use App\Jobs\ProcessPost;
use App\Models\Post;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;

test('users can list posts', function () {
    $post = Post::factory()->create();

    $this->get('/posts')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Posts/Index')
            ->has('posts', 1)
            ->where('posts.0.id', $post->id)
            ->where('posts.0.title', $post->title));
});

test('users can view a post', function () {
    $post = Post::factory()->create();

    $this->get("/posts/{$post->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Posts/Show')
            ->where('post.id', $post->id)
            ->where('post.title', $post->title));
});

test('users can view create form', function () {
    $this->get('/posts/create')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Posts/Create'));
});

test('store validates required fields', function () {
    $this->from('/posts/create')
        ->post('/posts', [])
        ->assertSessionHasErrors(['title', 'body']);
});

test('users can create a post and dispatch work', function () {
    Event::fake([PostCreated::class]);
    Queue::fake();

    $this->post('/posts', [
        'title' => 'Hello PHP',
        'body' => 'Body content',
    ])->assertRedirect();

    $post = Post::query()->where('title', 'Hello PHP')->first();
    expect($post)->not->toBeNull();

    Event::assertDispatched(PostCreated::class, fn (PostCreated $event) => $event->postId === $post->id);
    Queue::assertPushed(ProcessPost::class, fn (ProcessPost $job) => $job->postId === $post->id);
});

test('users can update a post', function () {
    $post = Post::factory()->create();

    $this->put("/posts/{$post->id}", [
        'title' => 'Updated',
        'body' => 'Updated body',
    ])->assertRedirect(route('posts.show', $post));

    expect($post->fresh()->title)->toBe('Updated');
});

test('users can delete a post', function () {
    $post = Post::factory()->create();

    $this->delete("/posts/{$post->id}")
        ->assertRedirect(route('posts.index'));

    expect(Post::query()->find($post->id))->toBeNull();
});

test('process post job marks processed and broadcasts', function () {
    Event::fake([PostProcessed::class]);

    $post = Post::factory()->create(['processed_at' => null]);

    (new ProcessPost($post->id))->handle();

    expect($post->fresh()->processed_at)->not->toBeNull();
    Event::assertDispatched(PostProcessed::class, fn (PostProcessed $event) => $event->postId === $post->id);
});

test('creating a post logs via listener when not faked', function () {
    Log::spy();

    $this->post('/posts', [
        'title' => 'Logged post',
        'body' => 'Body content',
    ])->assertRedirect();

    Log::shouldHaveReceived('info')
        ->withArgs(fn ($message, $context) => $message === 'post created' && $context['title'] === 'Logged post')
        ->atLeast()
        ->once();
});
