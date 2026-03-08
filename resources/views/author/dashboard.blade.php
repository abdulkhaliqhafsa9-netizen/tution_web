@extends('layouts.weblayout')

@section('content')
<div class="breadcrumbs" style="padding: 40px 0; background: #3498db; color: white;">
    <div class="container text-center">
        <h2>Author Dashboard</h2>
        <p>Welcome, {{ Auth::user()->name }}! Aap yahan se apne courses manage kar sakte hain.</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action active" style="background: #3498db; border-color: #3498db;">My Profile</a>
                        <a href="#" class="list-group-item list-group-item-action">My Courses</a>
                        <a href="#" class="list-group-item list-group-item-action">Earnings</a>
                        <a href="#" class="list-group-item list-group-item-action">Settings</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="card border-0 shadow-sm p-4 text-center">
                    <i class="bi bi-person-workspace" style="font-size: 3rem; color: #3498db;"></i>
                    <h3 class="mt-3">Tutor Control Panel</h3>
                    <p class="text-muted">Abhi tak aapne koi course add nahi kiya.</p>
                    <a href="#" class="btn btn-primary mt-3" style="background: #3498db; border: none;">Add New Course</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
