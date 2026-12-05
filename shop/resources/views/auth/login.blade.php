@extends('layout')
@section('title', 'دخول')
@section('content')
<div class="card card-body mx-auto" style="max-width:400px">
    <h5>تسجيل الدخول</h5>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="البريد الإلكتروني">
        <input type="password" name="password" class="form-control mb-2" placeholder="كلمة السر">
        <button class="btn btn-dark w-100">دخول</button>
    </form>
</div>
@endsection
