@extends('layouts.app')
@section('title','চেকআউট — Checkout | খাঁটিবাজার')
@section('content')
<section class="section narrow"><h1>চেকআউট · Checkout</h1>
<form method="POST" action="{{ route('checkout.place') }}" class="form-card">@csrf
  <label>আপনার নাম *<input name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}">@error('customer_name')<span class="err">{{ $message }}</span>@enderror</label>
  <label>মোবাইল নম্বর *<input name="phone" required inputmode="tel" value="{{ old('phone', auth()->user()->phone ?? '') }}">@error('phone')<span class="err">{{ $message }}</span>@enderror</label>
  <label>সম্পূর্ণ ঠিকানা *<textarea name="address" required rows="3">{{ old('address', auth()->user()->address ?? '') }}</textarea>@error('address')<span class="err">{{ $message }}</span>@enderror</label>
  <label>জেলা *<input name="district" required list="districts" value="{{ old('district', auth()->user()->district ?? '') }}"><datalist id="districts"><option>Dhaka</option><option>Chattogram</option><option>Khulna</option><option>Rajshahi</option><option>Sylhet</option><option>Barishal</option><option>Rangpur</option><option>Mymensingh</option><option>Cumilla</option><option>Narayanganj</option></datalist>@error('district')<span class="err">{{ $message }}</span>@enderror</label>
  <fieldset><legend>পেমেন্ট মেথড *</legend>
    <label class="variant"><input type="radio" name="payment_method" value="cod" checked> Cash on Delivery — পণ্য হাতে পেয়ে টাকা দিন</label>
    <label class="variant"><input type="radio" name="payment_method" value="bkash"> bKash (gateway stub — configure keys in .env)</label>
    <label class="variant"><input type="radio" name="payment_method" value="sslcommerz"> SSLCommerz Card (gateway stub)</label>
  </fieldset>
  <label>নোট (optional)<textarea name="notes" rows="2">{{ old('notes') }}</textarea></label>
  <div class="summary">
    @foreach($cart as $i)<p>{{ $i['name'] }} @if($i['variant_label'])({{ $i['variant_label'] }})@endif × {{ $i['quantity'] }} <span>৳{{ number_format($i['unit_price']*$i['quantity']) }}</span></p>@endforeach
    <p>Subtotal <span>৳{{ number_format($subtotal) }}</span></p>
    <p>Delivery <span>{{ $subtotal >= 2000 ? 'FREE' : 'ঢাকায় ৳৭০ · বাইরে ৳১৩০ (at confirmation)' }}</span></p>
  </div>
  <button class="btn btn-accent btn-block" type="submit">অর্ডার কনফার্ম করুন · Place Order</button>
</form></section>
@endsection
