<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortfolioOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $ownerEmail = config('app.portfolio_owner_email');

        if (! $user || ($ownerEmail && $user->email !== $ownerEmail)) {
            abort(403, 'Access denied. Only the portfolio owner can manage this area.');
        }

        return $next($request);
    }
}