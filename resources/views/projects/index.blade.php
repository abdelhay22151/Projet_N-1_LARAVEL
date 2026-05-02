@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Projects</h2>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">New Project</a>
        </div>

        {{-- Search Form --}}
        <form method="GET" action="{{ route('projects.index') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Type Projects to Search..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-outline-primary">Search</button>
                @if($search)
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>

        {{-- Projects List --}}
        @if($projects->count() > 0)
            <div class="row">
                @foreach($projects as $project)
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ $project->name }}</h5>
                                <p class="card-text">
                                    {{ $project->description ?? 'No description' }}
                                </p>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-primary">View & Edit</a>
                                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this project?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $projects->withQueryString()->links() }}
            </div>
        @else
            <div class="alert alert-info">
                @if($search)
                    No projects found matching "{{ $search }}"
                @else
                    No projects yet. Create your first project!
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
