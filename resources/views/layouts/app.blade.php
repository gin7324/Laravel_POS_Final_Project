<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace') · AetherWorkz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">A</span>
            <span><strong>AetherWorkz</strong><small>CHROME POS</small></span>
        </a>
        <div class="nav-caption">WORKSPACE</div>
        <nav class="navigation" aria-label="Main navigation">
            <a @class(['active' => request()->routeIs('dashboard')]) @if(request()->routeIs('dashboard')) aria-current="page" @endif href="{{ route('dashboard') }}"><span>◫</span> Overview</a>
            <a @class(['active' => request()->routeIs('sales.create')]) @if(request()->routeIs('sales.create')) aria-current="page" @endif href="{{ route('sales.create') }}"><span>＋</span> Record sale</a>
            <a @class(['active' => request()->routeIs('sales.history')]) @if(request()->routeIs('sales.history')) aria-current="page" @endif href="{{ route('sales.history') }}"><span>↗</span> Sales history</a>
            <div class="nav-caption">CATALOGUE</div>
            <a @class(['active' => request()->routeIs('products.*')]) @if(request()->routeIs('products.*')) aria-current="page" @endif href="{{ route('products.index') }}"><span>▤</span> Products</a>
            <a @class(['active' => request()->routeIs('customers.*')]) @if(request()->routeIs('customers.*')) aria-current="page" @endif href="{{ route('customers.index') }}"><span>◎</span> Customers</a>
            <div class="nav-caption">PEOPLE</div>
            <a @class(['active' => request()->routeIs('users.*')]) @if(request()->routeIs('users.*')) aria-current="page" @endif href="{{ route('users.index') }}"><span>♙</span> User accounts</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="secure-note"><span class="secure-dot"></span><span>Secure workspace<small>Inventory in sync</small></span></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit">↪ <span>Sign out</span></button>
            </form>
        </div>
    </aside>
    <main class="main">
        <header class="topbar">
            <div><span class="eyebrow">AETHERWORKZ / POS</span><h1>@yield('heading', 'Overview')</h1></div>
            <div class="user-chip">
                @if (auth()->user()->avatar)
                    <img class="avatar" src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->full_name }}">
                @else
                    <span class="avatar avatar-fallback">{{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}</span>
                @endif
                <span><strong>{{ auth()->user()->full_name }}</strong><small>{{ '@' . auth()->user()->username }}</small></span>
            </div>
        </header>
        @if (session('success'))<div class="notice success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice error">{{ session('error') }}</div>@endif
        @if ($errors->any())
            <div class="notice error"><strong>Please check the details below.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <section class="page-content">@yield('content')</section>
        <footer class="footer">AetherWorkz <span>·</span> Chrome point of sale</footer>
    </main>
</div>
</body>
</html>
