@extends('layouts.app')
@section('title','লগইন — Login | খাঁটিবাজার')
@section('content')
<section class="section narrow"><h1>লগইন · Login</h1>
<form method="POST" action="{{ route('login') }}" class="form-card">@csrf
  <label>মোবাইল নম্বর<input name="phone" required inputmode="tel" value="{{ old('phone') }}">@error('phone')<span class="err">{{ $message }}</span>@enderror</label>
  <label>পাসওয়ার্ড<input type="password" name="password" required>@error('password')<span class="err">{{ $message }}</span>@enderror</label>
  <button class="btn btn-primary btn-block" type="submit">Login</button>
  <p class="center">নতুন কাস্টমার? <a href="{{ route('register') }}">Register করুন</a></p>
  <p class="demo-note">Demo customer: phone 01700000002 · password Customer@123</p>
</form></section>
@endsection
