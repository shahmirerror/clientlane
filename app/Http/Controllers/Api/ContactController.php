<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\AuthorizesApiResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    use AuthorizesApiResource;

    public function index(Request $request): JsonResponse
    {
        $this->authorizeApiAction($request, 'view_any', 'contacts');

        return $this->paginatedResponse(Contact::query()->with('company')->latest()->paginate(25));
    }

    public function store(ContactRequest $request): JsonResponse
    {
        $this->authorizeApiAction($request, 'create', 'contacts');

        return response()->json(Contact::query()->create($request->validated())->load('company'), 201);
    }

    public function show(Request $request, Contact $contact): JsonResponse
    {
        $this->authorizeApiAction($request, 'view', 'contacts');

        return response()->json($contact->load(['company', 'activities', 'calls']));
    }

    public function update(ContactRequest $request, Contact $contact): JsonResponse
    {
        $this->authorizeApiAction($request, 'update', 'contacts');
        $contact->update($request->validated());

        return response()->json($contact->refresh()->load('company'));
    }

    public function destroy(Request $request, Contact $contact): JsonResponse
    {
        $this->authorizeApiAction($request, 'delete', 'contacts');
        $contact->delete();

        return response()->json(null, 204);
    }
}
