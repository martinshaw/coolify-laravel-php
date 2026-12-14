<?php

use App\Events\DemoPing;
use App\Events\QueueRunUpdated;
use App\Jobs\CompleteQueueRun;
use App\Models\QueueRun;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;

test('demos hub page renders', function () {
    $this->get('/demos')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Demos/Index'));
});

test('ssr demo page includes marker', function () {
    $this->get('/demos/ssr')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Demos/Ssr')
            ->has('marker')
            ->has('ssrEnabled')
            ->has('ssrURL')
            ->has('renderedAt'));
});

test('reverb demo page renders', function () {
    $this->get('/demos/reverb')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Demos/Reverb')
            ->has('broadcastConnection')
            ->has('reverbKeyConfigured'));
});

test('reverb ping requires message', function () {
    $this->from('/demos/reverb')
        ->post('/demos/reverb/pings', [])
        ->assertSessionHasErrors('message');
});

test('reverb ping dispatches demo ping event', function () {
    Event::fake([DemoPing::class]);

    $this->from('/demos/reverb')
        ->post('/demos/reverb/pings', ['message' => 'Hello from Reverb'])
        ->assertRedirect('/demos/reverb');

    Event::assertDispatched(DemoPing::class, fn (DemoPing $event) => $event->message === 'Hello from Reverb');
});

test('queue demo page lists runs', function () {
    QueueRun::factory()->create(['message' => 'demo run', 'status' => 'pending']);

    $this->get('/demos/queue')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Demos/Queue')
            ->has('runs', 1)
            ->where('runs.0.message', 'demo run'));
});

test('queue run requires message', function () {
    $this->from('/demos/queue')
        ->post('/demos/queue/runs', [])
        ->assertSessionHasErrors('message');
});

test('queue run dispatches complete job', function () {
    Queue::fake();

    $this->from('/demos/queue')
        ->post('/demos/queue/runs', ['message' => 'Process me'])
        ->assertRedirect('/demos/queue');

    Queue::assertPushed(CompleteQueueRun::class);
    expect(QueueRun::query()->where('message', 'Process me')->where('status', 'pending')->exists())->toBeTrue();
});

test('complete queue run job advances status', function () {
    Event::fake([QueueRunUpdated::class]);

    $run = QueueRun::factory()->create(['status' => 'pending']);

    (new CompleteQueueRun($run->id))->handle();

    $run->refresh();
    expect($run->status)->toBe('completed')
        ->and($run->started_at)->not->toBeNull()
        ->and($run->finished_at)->not->toBeNull();

    Event::assertDispatched(QueueRunUpdated::class);
});
