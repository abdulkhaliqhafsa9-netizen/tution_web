@extends('layouts.weblayout')

@section('content')
<div class="breadcrumbs" style="padding: 40px 0; background: #f8f9fa;">
    <div class="container text-center">
        <h2>Forgot Password</h2>
        <p>Humein apna email batayein, hum password reset link bhej denge.</p>
    </div>
</div>

<section class="forgot-password section py-5">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 p-4">

                    <div class="mb-4 text-sm text-muted">
                        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.') }}
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success mb-4">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus />
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success w-100 py-2" style="background-color: #5fcf80; border-color: #5fcf80;">
                                {{ __('Email Password Reset Link') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
