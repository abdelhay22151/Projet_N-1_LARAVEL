@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-10">
        <div class="card">
            <div class="card-body text-center py-5">
                <h1 class="display-4 mb-4">Welcome to Task Manager</h1>
                <p class="lead mb-4">Organize your projects and tasks efficiently</p>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">Get Started</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Sign In</a>
                @else
                    <a href="{{ route('projects.index') }}" class="btn btn-primary btn-lg">View Projects</a>
                @endguest
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Manage Projects</h5>
                        <p class="card-text">Create and organize your projects with ease</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Track Tasks</h5>
                        <p class="card-text">Keep track of all your tasks and their status</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Secure Access</h5>
                        <p class="card-text">Your data is safe with user authentication</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
