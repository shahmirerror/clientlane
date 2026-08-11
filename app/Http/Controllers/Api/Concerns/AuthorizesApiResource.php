<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

trait AuthorizesApiResource
{
    protected function authorizeApiAction(Request $request, string $action, string $table): void
    {
        $user = $request->user();

        abort_unless(
            $user?->is_admin && ($user->hasRole('super-admin') || $user->can("{$action}_{$table}")),
            403,
        );
    }

    protected function paginatedResponse(LengthAwarePaginator $paginator): JsonResponse
    {
        return JsonResource::collection($paginator)->response();
    }
}
