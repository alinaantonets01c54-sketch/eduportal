<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // ПР 3-10: список завдань у форматі JSON-масиву.
    public function index()
    {
        return response()->json(Task::orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:255']);
        $task = new Task;
        $task->title = $data['title'];
        $task->save();
        return response()->json($task, 201);
    }
}
