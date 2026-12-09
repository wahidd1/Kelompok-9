@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-5 col-lg-4">
        <div class="card dppl-auth-card">
            <h2 class="text-center dppl-auth-title mb-4">Login</h2>

            @error('email')
                <div class="alert alert-danger small rounded-3">{{ $message }}</div>
            @enderror

            <div class="dppl-auth-tabs mb-4">
                <button type="button" id="tabUser" class="btn btn-primary">User</button>
                <button type="button" id="tabAdmin" class="btn btn-outline-primary">Admin</button>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="hidden" name="role" id="inputRole" value="user">

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <button type="submit" class="btn btn-dppl-primary w-100">Masuk</button>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/login.js') }}" integrity="sha384-23Lxx0EjbRFU2JILipSEibJikXXdh5U+ixevn1spmiCJWiYy3w7fgzGuoX03MU94" crossorigin="anonymous"></script>
@endsection