<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;

class JwtAuth
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        try {
            $data = JWT::decode($request->cookie('token'), new Key(config('app.key'), 'HS256'));
        } catch (\Throwable) {
            return redirect()->route('login');
        }

        if ($roles && !in_array($data->role, $roles)) {
            abort(403, 'Недостатньо прав');
        }

        $request->attributes->set('email', $data->email);
        $request->attributes->set('role', $data->role);

        return $next($request);
    }
}
