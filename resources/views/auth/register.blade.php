@extends('layouts.weblayout')

@section('content')
<div class="breadcrumbs" style="padding: 40px 0; background: #f8f9fa;">
    <div class="container text-center" data-aos="fade-in">
        <h2>Register</h2>
        <p>Hafsa's Tutors ka hissa ban'ne ke liye niche diya gaya form fill karein.</p>
    </div>
</div>

<section class="register-section py-5">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-sm border-0 p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-dark fw-bold">Register As</label>
                            <select name="role" class="form-control" required>
                                <option value="0">Student / User</option>
                                <option value="1">Author / Tutor</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-dark fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="example@mail.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-dark fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Create a strong password" required autocomplete="new-password">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-dark fw-bold">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat your password" required>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success py-2 fw-bold" style="background-color: #5fcf80; border-color: #5fcf80;">
                                Create Account
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <span class="text-muted small">Already have an account? </span>
                            <a href="{{ route('login') }}" class="small fw-bold" style="color: #5fcf80;">Login here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
