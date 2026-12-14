<?php

namespace App\Jobs;

use App\Events\QueueRunUpdated;
use App\Models\QueueRun;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CompleteQueueRun implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $queueRunId,
    ) {}

    public function handle(): void
    {
        $run = QueueRun::query()->findOrFail($this->queueRunId);

        $run->status = 'running';
        $run->started_at = now();
        $run->save();

        QueueRunUpdated::dispatch($run->id, $run->status);

        if (! app()->environment('testing')) {
            sleep(2);
        }

        $run->status = 'completed';
        $run->finished_at = now();
        $run->save();

        QueueRunUpdated::dispatch($run->id, $run->status);
    }
}
