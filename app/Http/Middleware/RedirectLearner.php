<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectLearner
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->role === Role::Learner) {
            return redirect()->route('training');
        }

        return $next($request);
    }
}
