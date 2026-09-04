<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
public function index(Request $request)
{
    $query = Task::where('user_id', auth()->id());

    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('status', 'like', "%{$search}%")
              ->orWhere('priority', 'like', "%{$search}%");

        });

    }

    $tasks = $query->latest()->paginate(10);

    return view('tasks.index', compact('tasks'));
}

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request){
        $request->validate([
        'title' => 'required',
        'description' => 'required',
        'status' => 'required',
        'priority' => 'required',
    ]);

    Task::create([
        'user_id' => auth()->id(),
        'title' => $request->title,
        'description' => $request->description,
        'status' => $request->status,
        'priority' => $request->priority,
    ]);

    return redirect()
        ->route('tasks.index')
        ->with('success', 'Task berhasil ditambahkan!');

    }

    public function edit(Task $task)
{
    if($task->user_id != auth()->id()){
        abort(403);
    }
    return view('tasks.update', compact('task'));
}

       public function update(Request $request, Task $task)
{
    if($task->user_id != auth()->id()){
        abort(403);
    }
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'status' => 'required',
        'priority' => 'required',
    ]);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'status' => $request->status,
        'priority' => $request->priority,
    ]);

    return redirect()
        ->route('tasks.index')
        ->with('success', 'Task berhasil diupdate!');
}
       public function destroy(Task $task)
{
        if($task->user_id != auth()->id()){
        abort(403);
    }
         $task->delete();

        return redirect()
        ->route('tasks.index')
        ->with('success', 'Task berhasil dihapus!');
}
    
}
