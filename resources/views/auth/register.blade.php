@extends('layouts.app')
@section('title','রেজিস্টার — Create Account | খাঁটিবাজার')
@section('content')
<section class="section narrow"><h1>অ্যাকাউন্ট খুলুন · Register</h1>
<form method="POST" action="{{ route('register') }}" class="form-card">@csrf
  <label>নাম *<input name="name" required value="{{ old('name') }}">@error('name')<span class="err">{{ $message }}</span>@enderror</label>
  <label>মোবাইল নম্বর *<input name="phone" required inputmode="tel" value="{{ old('phone') }}">@error('phone')<span class="err">{{ $message }}</span>@enderror</label>
  <label>ইমেইল (optional)<input type="email" name="email" value="{{ old('email') }}">@error('email')<span class="err">{{ $message }}</span>@enderror</label>
  <label>ঠিকানা<input name="address" value="{{ old('address') }}"></label>
  <label>জেলা<input name="district" value="{{ old('district') }}"></label>
  <label>পাসওয়ার্ড * (min 8)<input type="password" name="password" required>@error('password')<span class="err">{{ $message }}</span>@enderror</label>
  <label>পাসওয়ার্ড আবার দিন *<input type="password" name="password_confirmation" required></label>
  <button class="btn btn-accent btn-block" type="submit">Create Account</button>
</form></section>
@endsection
