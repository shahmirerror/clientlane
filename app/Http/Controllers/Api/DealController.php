<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\AuthorizesApiResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\DealRequest;
use App\Models\Deal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DealController extends Controller
{
    use AuthorizesApiResource;

    public function index(Request $request): JsonResponse
    {
        $this->authorizeApiAction($request, 'view_any', 'deals');

        return $this->paginatedResponse(Deal::query()->with(['contact', 'company'])->latest()->paginate(25));
    }

    public function store(DealRequest $request): JsonResponse
    {
        $this->authorizeApiAction($request, 'create', 'deals');

        return response()->json(Deal::query()->create($request->validated()), 201);
    }

    public function show(Request $request, Deal $deal): JsonResponse
    {
        $this->authorizeApiAction($request, 'view', 'deals');

        return response()->json($deal->load(['contact', 'company']));
    }

    public function update(DealRequest $request, Deal $deal): JsonResponse
    {
        $this->authorizeApiAction($request, 'update', 'deals');
        $deal->update($request->validated());

        return response()->json($deal->refresh());
    }

    public function destroy(Request $request, Deal $deal): JsonResponse
    {
        $this->authorizeApiAction($request, 'delete', 'deals');
        $deal->delete();

        return response()->json(null, 204);
    }
}
