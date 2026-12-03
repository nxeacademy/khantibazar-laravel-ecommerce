@extends('layouts.app')
@section('title','অর্ডার সফল হয়েছে — Order Confirmed | খাঁটিবাজার')
@section('content')
<section class="section narrow center">
  <div class="success-icon">✅</div><h1>ধন্যবাদ! আপনার অর্ডার কনফার্ম হয়েছে</h1>
  <p>Order Number: <strong class="order-no">{{ $order->order_number }}</strong></p>
  <p>মোট: <strong>৳{{ number_format($order->total) }}</strong> (Delivery ৳{{ number_format($order->delivery_fee) }}@if($order->discount) · Coupon {{ $order->coupon_code }}: −৳{{ number_format($order->discount) }} সাশ্রয়!@endif) · Payment: {{ strtoupper($order->payment_method) }}</p>
  <p>আমাদের টিম ফোনে কনফার্ম করে পার্সেল পাঠিয়ে দেবে।</p>
  <a class="btn btn-primary" href="{{ route('track.order', $order->order_number) }}">📦 Track Your Order</a> <a class="btn btn-ghost" href="{{ route('shop') }}">আরও কিনুন</a>
</section>
@endsection
