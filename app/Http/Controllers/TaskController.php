<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return auth()->user()->tasks()->get();
    }

    public function store(Request $request)
    {
        return auth()->user()->tasks()->create($request->only('title'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        $task->update($request->only(['title', 'is_completed']));
        return $task;
    }

    public function destroy($id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        $task->delete();
        return response()->json(['deleted' => true]);
    }
}
