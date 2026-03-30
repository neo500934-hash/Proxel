@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="container" style="max-width:420px;margin:60px auto;">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{ __('Login') }}</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required />
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember" />
                        <label for="remember" class="form-check-label">Remember me</label>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <button class="theme-btn five btn form-control">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
