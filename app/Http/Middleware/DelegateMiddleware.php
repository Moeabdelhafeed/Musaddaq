<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponse;
use App\Models\Delegation;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DelegateMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $hasActiveDelegation = Delegation::where('delegate_id', $request->user()->id)
            ->where('status', 'active')
            ->exists();

        if (!$hasActiveDelegation) {
            return ApiResponse::error(__('api.no_active_delegation'), null, 403);
        }

        return $next($request);
    }
}
