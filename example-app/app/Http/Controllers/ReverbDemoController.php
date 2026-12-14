<?php

namespace App\Http\Controllers;

use App\Events\DemoPing;
use App\Http\Requests\StoreReverbPingRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ReverbDemoController extends Controller
{
    public function show(): Response
    {
        $reverb = config('broadcasting.connections.reverb');

        return Inertia::render('Demos/Reverb', [
            'broadcastConnection' => (string) config('broadcasting.default'),
            'reverbURL' => $this->reverbUrl($reverb),
            'reverbAppID' => (string) ($reverb['app_id'] ?? ''),
            'reverbKeyConfigured' => filled($reverb['key'] ?? null),
        ]);
    }

    public function storePing(StoreReverbPingRequest $request): RedirectResponse
    {
        DemoPing::dispatch(
            $request->validated('message'),
            now()->utc()->format('Y-m-d\TH:i:s.v\Z'),
        );

        return redirect()
            ->route('demos.reverb')
            ->with('toast', 'Ping broadcast dispatched (queue delivers it to Reverb).');
    }

    /**
     * @param  array<string, mixed>|null  $reverb
     */
    private function reverbUrl(?array $reverb): string
    {
        if ($reverb === null) {
            return '';
        }

        $scheme = $reverb['options']['scheme'] ?? 'https';
        $host = $reverb['options']['host'] ?? '';
        $port = $reverb['options']['port'] ?? null;

        if ($host === '') {
            return '';
        }

        $portSuffix = $port ? ':'.$port : '';

        return "{$scheme}://{$host}{$portSuffix}";
    }
}
