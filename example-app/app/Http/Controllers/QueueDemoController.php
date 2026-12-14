<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQueueRunRequest;
use App\Jobs\CompleteQueueRun;
use App\Models\QueueRun;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class QueueDemoController extends Controller
{
    public function show(): Response
    {
        $runs = QueueRun::query()
            ->latest('created_at')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        return Inertia::render('Demos/Queue', [
            'queueConnection' => (string) config('queue.default'),
            'runs' => $runs,
        ]);
    }

    public function storeRun(StoreQueueRunRequest $request): RedirectResponse
    {
        $run = QueueRun::query()->create([
            'status' => 'pending',
            'message' => $request->validated('message'),
        ]);

        CompleteQueueRun::dispatch($run->id);

        return redirect()
            ->route('demos.queue')
            ->with('toast', 'Queue run dispatched. Watch status move pending → running → completed.');
    }
}
