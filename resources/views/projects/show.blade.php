@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-12">
        {{-- Project Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>{{ $project->name }}</h2>
            <div>
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-primary">Edit Project</a>
                <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
            </div>
        </div>

        <p class="text-muted">{{ $project->description ?? 'No description' }}</p>
        <hr>

        {{-- Search Tasks --}}
        <form method="GET" action="{{ route('projects.tasks.index', $project) }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Type Task to Search..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-outline-primary">Search</button>
                @if($search)
                    <a href="{{ route('projects.tasks.index', $project) }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>

        {{-- Completed Count --}}
        <div class="alert alert-info">
            <strong>{{ $completedCount ?? 0 }} Completed</strong>
        </div>

        {{-- Add Task Form --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Add New Task</h5>
                <form method="POST" action="{{ route('projects.tasks.store', $project) }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-5 mb-2">
                            <input type="text" name="title" class="form-control"
                                   placeholder="Enter Task Title" required>
                        </div>
                        <div class="col-md-5 mb-2">
                            <input type="text" name="description" class="form-control"
                                   placeholder="Enter Task Description">
                        </div>
                        <div class="col-md-2 mb-2">
                            <button type="submit" class="btn btn-primary w-100">Save Task</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tasks List --}}
        @if($tasks->count() > 0)
            <div class="row">
                @foreach($tasks as $task)
                    <div class="col-md-12 mb-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 {{ $task->status === 'completed' ? 'text-muted text-decoration-line-through' : '' }}">
                                        {{ $task->title }}
                                    </h6>
                                    <p class="mb-0 text-muted small">
                                        {{ $task->description ?? 'No description' }}
                                    </p>
                                    <span class="badge bg-{{ $task->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </div>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                       class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $tasks->withQueryString()->links() }}
            </div>
        @else
            <div class="alert alert-info">
                @if($search)
                    No tasks found matching "{{ $search }}"
                @else
                    No tasks yet. Add your first task above!
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
