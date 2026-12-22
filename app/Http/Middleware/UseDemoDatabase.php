<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class UseDemoDatabase
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! is_demo()) {
            return $next($request);
        }

        $path = config('database.connections.demo.database');
        if ($path !== ':memory:') {
            abort_unless(is_file($path) && realpath($path) !== realpath(DB::connection()->getDatabaseName()), 503,
                'Database demo belum tersedia.');
        }

        // Select the demo store before Laravel starts the session or resolves a user.
        $previous = config()->getMany(['session.cookie', 'session.connection', 'session.domain']);
        config([
            'session.cookie' => $previous['session.cookie'].'_demo',
            'session.connection' => config('session.driver') === 'database' ? 'demo' : $previous['session.connection'],
            'session.domain' => null,
        ]);

        try {
            return DB::usingConnection('demo', fn () => $next($request));
        } finally {
            config($previous);
        }
    }
}
