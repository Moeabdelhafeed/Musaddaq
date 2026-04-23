<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponse;
use App\Models\Delegation;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DelegationOwnerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $delegationId = $request->input('delegation_id') ?? $request->input('id');

        if (!$delegationId) {
            return ApiResponse::error(__('api.delegation_id_required'), null, 400);
        }

        $delegation = Delegation::find($delegationId);

        if (!$delegation || $delegation->owner_id !== $request->user()->id) {
            return ApiResponse::error(__('api.unauthorized_delegation'), null, 403);
        }

        return $next($request);
    }
}
