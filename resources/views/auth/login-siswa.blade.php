@extends('layouts.master')

@section('title', 'Login Siswa')

@section('content')
<div class="container py-5" style="max-width: 450px">
    <h3 class="mb-4 text-center">🎓 Login Siswa</h3>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input type="hidden" name="role" value="siswa">

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">
            Login sebagai Siswa
        </button>
    </form>
</div>
@endsection