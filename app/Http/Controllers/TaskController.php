<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks for a project.
     */
    public function index(Project $project, Request $request)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $search = $request->input('search');

        $tasks = $project->tasks()
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $completedCount = $project->tasks()->where('status', 'completed')->count();

        return view('tasks.index', compact('project', 'tasks', 'search', 'completedCount'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        return view('tasks.create', compact('project'));
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $project->tasks()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        return redirect()->route('projects.tasks.index', $project)
            ->with('success', 'Task Created Successfully');
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Project $project, Task $task)
    {
        if ($project->user_id !== Auth::id() || $task->project_id !== $project->id) {
            abort(403);
        }

        return view('tasks.edit', compact('project', 'task'));
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Project $project, Task $task)
    {
        if ($project->user_id !== Auth::id() || $task->project_id !== $project->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,completed'],
        ]);

        $task->update($validated);

        return redirect()->route('projects.tasks.index', $project)
            ->with('success', 'Task Updated Successfully');
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Project $project, Task $task)
    {
        if ($project->user_id !== Auth::id() || $task->project_id !== $project->id) {
            abort(403);
        }

        $task->delete();

        return redirect()->route('projects.tasks.index', $project)
            ->with('success', 'Task Deleted Successfully');
    }
}
