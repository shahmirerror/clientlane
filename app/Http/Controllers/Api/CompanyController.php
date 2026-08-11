<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\AuthorizesApiResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CompanyRequest;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    use AuthorizesApiResource;

    public function index(Request $request): JsonResponse
    {
        $this->authorizeApiAction($request, 'view_any', 'companies');

        return $this->paginatedResponse(Company::query()->withCount('contacts')->latest()->paginate(25));
    }

    public function store(CompanyRequest $request): JsonResponse
    {
        $this->authorizeApiAction($request, 'create', 'companies');

        return response()->json(Company::query()->create($request->validated()), 201);
    }

    public function show(Request $request, Company $company): JsonResponse
    {
        $this->authorizeApiAction($request, 'view', 'companies');

        return response()->json($company->load('contacts'));
    }

    public function update(CompanyRequest $request, Company $company): JsonResponse
    {
        $this->authorizeApiAction($request, 'update', 'companies');
        $company->update($request->validated());

        return response()->json($company->refresh());
    }

    public function destroy(Request $request, Company $company): JsonResponse
    {
        $this->authorizeApiAction($request, 'delete', 'companies');
        $company->delete();

        return response()->json(null, 204);
    }
}
