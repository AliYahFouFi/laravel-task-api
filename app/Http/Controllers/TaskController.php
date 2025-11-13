<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TaskController extends Controller
{
    // GET /api/tasks?status=&user=
    public function index(Request $request)
    {
        $status = $request->query('status');
        $userId = $request->query('user');

        $queryKey = 'tasks:' . md5(json_encode($request->query()));

        $tasks = Cache::remember($queryKey, 60, function () use ($status, $userId) {
            $query = Task::with('user');

            if ($status) {
                $query->where('status', $status);
            }

            if ($userId) {
                $query->where('user_id', $userId);
            }

            return $query->latest()->get();
        });

        return TaskResource::collection($tasks);
    }

    // POST /api/tasks
    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();

        $task = Task::create([
            'user_id'     => $request->user()->id,
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => $data['status'] ?? 'pending',
            'due_date'    => $data['due_date'] ?? null,
        ]);

        Cache::flush();

        return new TaskResource($task);
    }

    // PUT /api/tasks/{task}
    public function update(UpdateTaskRequest $request, Task $task)
    {
        // Ownership check
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->update($request->validated());

        Cache::flush();

        return new TaskResource($task);
    }

    // DELETE /api/tasks/{task}
    public function destroy(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // soft delete (because model uses SoftDeletes)
        $task->delete();

        Cache::flush();

        return response()->json(['message' => 'Task deleted']);
    }
}
