@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm p-4">
            <h2 class="text-center mb-4">Login</h2>

            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="btn-group w-100 mb-4">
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

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/login.js') }}" integrity="sha384-23Lxx0EjbRFU2JILipSEibJikXXdh5U+ixevn1spmiCJWiYy3w7fgzGuoX03MU94" crossorigin="anonymous"></script>
@endsection