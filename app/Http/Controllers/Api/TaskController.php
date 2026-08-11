<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\AuthorizesApiResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use AuthorizesApiResource;

    public function index(Request $request): JsonResponse
    {
        $this->authorizeApiAction($request, 'view_any', 'tasks');

        return $this->paginatedResponse(Task::query()->with(['contact', 'deal', 'project'])->latest()->paginate(25));
    }

    public function store(TaskRequest $request): JsonResponse
    {
        $this->authorizeApiAction($request, 'create', 'tasks');

        return response()->json(Task::query()->create($request->validated()), 201);
    }

    public function show(Request $request, Task $task): JsonResponse
    {
        $this->authorizeApiAction($request, 'view', 'tasks');

        return response()->json($task->load(['contact', 'deal', 'project']));
    }

    public function update(TaskRequest $request, Task $task): JsonResponse
    {
        $this->authorizeApiAction($request, 'update', 'tasks');
        $task->update($request->validated());

        return response()->json($task->refresh());
    }

    public function destroy(Request $request, Task $task): JsonResponse
    {
        $this->authorizeApiAction($request, 'delete', 'tasks');
        $task->delete();

        return response()->json(null, 204);
    }
}
