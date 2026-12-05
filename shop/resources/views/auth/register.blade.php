@extends('layout')
@section('title', 'حساب جديد')
@section('content')
<div class="card card-body mx-auto" style="max-width:400px">
    <h5>إنشاء حساب</h5>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input name="name" value="{{ old('name') }}" class="form-control mb-2" placeholder="الاسم">
        <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="البريد الإلكتروني">
        <input type="password" name="password" class="form-control mb-2" placeholder="كلمة السر (6 أحرف على الأقل)">
        <input type="password" name="password_confirmation" class="form-control mb-2" placeholder="تأكيد كلمة السر">
        <button class="btn btn-primary w-100">تسجيل</button>
    </form>
</div>
@endsection
