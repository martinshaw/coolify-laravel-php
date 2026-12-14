<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class SsrDemoController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Demos/Ssr', [
            'ssrEnabled' => (bool) config('inertia.ssr.enabled'),
            'ssrURL' => (string) config('inertia.ssr.url'),
            'marker' => 'ssr-marker-'.bin2hex(random_bytes(8)),
            'renderedAt' => now()->utc()->format('Y-m-d\TH:i:s.v\Z'),
        ]);
    }
}
