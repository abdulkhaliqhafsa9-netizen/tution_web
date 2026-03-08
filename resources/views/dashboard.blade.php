@extends('layouts.weblayout')

@section('content')
<div class="breadcrumbs" style="padding: 40px 0; background: #5fcf80; color: white;">
    <div class="container text-center">
        <h2>Admin Dashboard</h2>
        <p>Khush-amdeed! Aap yahan se apni website manage kar sakte hain.</p>
    </div>
</div>

<section class="dashboard-content py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="list-group shadow-sm">
                    <a href="#" class="list-group-item list-group-item-action active" style="background: #5fcf80; border-color: #5fcf80;">
                        Overview
                    </a>
                    <a href="{{ route('web.courses') }}" class="list-group-item list-group-item-action">Manage Courses</a>
                    <a href="{{ route('web.trainers') }}" class="list-group-item list-group-item-action">View Trainers</a>
                    <a href="{{ route('web.index') }}" class="list-group-item list-group-item-action">Go to Website</a>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="card border-0 shadow-sm p-4">
                    <h3>Welcome, {{ Auth::user()->name }}!</h3>
                    <hr>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card bg-light border-0 p-3 mb-3">
                                <h5 class="text-muted">Total Users</h5>
                                <h2>150</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light border-0 p-3 mb-3">
                                <h5 class="text-muted">Active Courses</h5>
                                <h2>12</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light border-0 p-3 mb-3">
                                <h5 class="text-muted">Pending Requests</h5>
                                <h2>5</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
