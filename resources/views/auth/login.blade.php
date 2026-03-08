@extends('layouts.weblayout')

@section('content')
<div class="breadcrumbs" style="padding: 40px 0;">
    <div class="container">
        <h2>Login</h2>
    </div>
</div>

<section id="login" class="login section">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-sm p-4 border-0">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                                <label class="form-check-label" for="remember_me">Remember me</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-muted small">Forgot password?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2" style="background-color: #5fcf80; border-color: #5fcf80;">
                            Log in
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
