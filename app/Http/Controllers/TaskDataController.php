<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskDataController extends Controller
{
    // ПР 3-11: серверний API GET/POST /tasks/data.
    public function index(): JsonResponse
    {
        $tasks = Task::orderByDesc('id')->get(['id', 'title', 'description']);

        return response()->json(['data' => $tasks]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $task = Task::create($data);

        return response()->json([
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
            ],
            'message' => 'Task created',
        ], 201);
    }
}
