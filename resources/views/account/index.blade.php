@extends('layouts.app')
@section('title','আমার অ্যাকাউন্ট — My Account | খাঁটিবাজার')
@section('content')
<section class="section"><h1>আমার অ্যাকাউন্ট · {{ auth()->user()->name }}</h1>
<div class="account-grid">
  <div class="form-card"><h3>প্রোফাইল</h3>
    <form method="POST" action="{{ route('account.profile') }}">@csrf
      <label>নাম<input name="name" value="{{ auth()->user()->name }}" required></label>
      <label>ঠিকানা<input name="address" value="{{ auth()->user()->address }}"></label>
      <label>জেলা<input name="district" value="{{ auth()->user()->district }}"></label>
      <p><small>Phone: {{ auth()->user()->phone }} · Email: {{ auth()->user()->email }}</small></p>
      <button class="btn btn-primary" type="submit">Save</button>
    </form>
  </div>
  <div><h3>সাম্প্রতিক অর্ডার</h3>
    @forelse($orders as $o)<p class="order-row"><a href="{{ route('track.order', $o->order_number) }}">{{ $o->order_number }}</a> — {{ $o->statusLabel() }} — ৳{{ number_format($o->total) }} <small>{{ $o->created_at->format('d M Y') }}</small></p>
    @empty<p>এখনো কোনো অর্ডার নেই। <a href="{{ route('shop') }}">Shop now</a></p>@endforelse
    <a class="btn btn-ghost" href="{{ route('account.orders') }}">সব অর্ডার দেখুন</a> <a class="btn btn-ghost" href="{{ route('account.wishlist') }}">❤️ Wishlist</a>
  </div>
</div></section>
@endsection
