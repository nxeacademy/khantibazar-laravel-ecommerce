<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','Admin') — Khantibazar Admin</title><meta name="robots" content="noindex,nofollow"><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body class="admin-body">
<header class="admin-header"><strong>খাঁটিবাজার Admin</strong><nav>
<a href="{{ route('admin.dashboard') }}">Dashboard</a><a href="{{ route('admin.products') }}">Products</a><a href="{{ route('admin.categories') }}">Categories</a><a href="{{ route('admin.orders') }}">Orders</a><a href="{{ route('admin.customers') }}">Customers</a><a href="{{ route('home') }}" target="_blank">View Store</a>
<form method="POST" action="{{ route('admin.logout') }}" class="inline">@csrf<button class="link-btn" type="submit">Logout</button></form></nav></header>
@if(session('success'))<div class="flash container">{{ session('success') }}</div>@endif
<main class="container">@yield('content')</main></body></html>
