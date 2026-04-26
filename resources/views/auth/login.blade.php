@extends('templates.style')

@extends('templates.layout', ['hideNavigation' => true])

@section('title', 'Login')

@section('content')
@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    {{ $errors->first() }}
</div>
@endif

<div class="d-flex justify-content-center" style="min-height:80vh;">
    <div class="align-self-center mt-5 mb-5" style="width:400px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-4 text-center">Login</h4>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                    <div class="d-flex justify-content-center align-items-center" style="height: 10vh;">
                        <p>If you don't have any account, <a href="{{ route('register') }}">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection