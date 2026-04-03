@extends('frontend.layouts.main')

@section('content')
<div class="auth-card">
  <div class="auth-header">
    <i class="fa-solid fa-seedling"></i>
    <h2>أنشئ حسابك</h2>
    <p>انضم لمساحة دعم آمنة ومُلهمة</p>
  </div>

  <form method="POST" action="{{ route('register') }}">
    @csrf
    <input type="text" name="name" value="{{ old('name') }}" placeholder="الاسم الكامل" required autofocus autocomplete="name">
    @error('name')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <input type="email" name="email" value="{{ old('email') }}" placeholder="البريد الإلكتروني" required autocomplete="email">
    @error('email')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <input type="password" name="password" placeholder="كلمة المرور" required autocomplete="new-password">
    @error('password')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور" required autocomplete="new-password">

    <button type="submit">إنشاء الحساب</button>
  </form>

  <div class="switch-link">
    لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a>
  </div>
</div>
@endsection
