@extends('frontend.layouts.main')

@section('content')
<div class="auth-card">
  <div class="auth-header">
    <i class="fa-solid fa-heart-circle-check"></i>
    <h2>مرحبًا بعودتك</h2>
    <p>مساحتك الآمنة تبدأ من هنا 🤍</p>
  </div>

  <form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="email" name="email" value="{{ old('email') }}" placeholder="البريد الإلكتروني" required autofocus autocomplete="email">
    @error('email')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <input type="password" name="password" placeholder="كلمة المرور" required autocomplete="current-password">
    @error('password')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <label class="d-flex align-items-center justify-content-between gap-2 my-2">
      <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
      <span class="small">تذكرني</span>
    </label>
 
    <button type="submit">تسجيل الدخول</button>
  </form>

  <div class="switch-link">
    ليس لديك حساب؟ <a href="{{ route('register') }}">إنشاء حساب جديد</a>
  </div>
  @if (Route::has('password.request'))
  <div class="switch-link mt-2">
    <a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
  </div>
  @endif
</div>
@endsection
