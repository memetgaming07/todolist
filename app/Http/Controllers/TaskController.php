<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
        public function index(Request $request)
    {
        $query = Task::where('user_id', Auth::id());

        if ($request->filter === 'done') {
            $query->where('is_done', true);
        } elseif ($request->filter === 'pending') {
            $query->where('is_done', false);
        }

        $tasks = $query->orderByRaw("
            CASE
                WHEN priority = 'high' THEN 1
                WHEN priority = 'medium' THEN 2
                ELSE 3
            END
        ")->orderBy('deadline', 'asc')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        Task::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
        ]);

        return redirect()->back();
    }


    public function update(Request $request, Task $task)
    {
        $task->update(['is_done' => !$task->is_done]);
        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back();
    }
}
