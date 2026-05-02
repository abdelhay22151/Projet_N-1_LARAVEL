@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h1 class="mb-4">About Us</h1>
                <p class="lead">Task Management Application helps you organize your work and track your progress efficiently.</p>
                <hr>
                <h4>Features</h4>
                <ul class="list-group list-group-flush mt-3">
                    <li class="list-group-item">Create and manage multiple projects</li>
                    <li class="list-group-item">Add tasks to each project</li>
                    <li class="list-group-item">Track task status (Pending/Completed)</li>
                    <li class="list-group-item">Search functionality</li>
                    <li class="list-group-item">Secure user authentication</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
