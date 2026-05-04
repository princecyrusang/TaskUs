<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    public function dashboard(){
        // Retrieve all tasks from the database
        $tasks = Task::all(); 
        
        $total = $tasks->count();
        $newCount = $tasks->where('status', 'new')->count();
        $progressCount = $tasks->where('status', 'progress')->count();
        $completedCount = $tasks->where('status', 'completed')->count();

        // Calculate percentages for the analytics circles
        $newPercent = $total > 0 ? round(($newCount / $total) * 100) : 0;
        $progressPercent = $total > 0 ? round(($progressCount / $total) * 100) : 0;
        $completedPercent = $total > 0 ? round(($completedCount / $total) * 100) : 0;

        // You MUST include 'tasks' in the compact function
        return view('tasks.dashboard', compact(
            'tasks', 'total', 'newCount', 'progressCount', 'completedCount', 
            'newPercent', 'progressPercent', 'completedPercent'
        ));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required']);
        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'new',
            'priority' => $request->priority,
            'due_date' => $request->due_date,
        ]);
        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update(['status' => $request->status]);
        return redirect()->back();
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return redirect()->back();
    }
}