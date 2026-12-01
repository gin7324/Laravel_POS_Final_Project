<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff sign in · AetherWorkz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand login-brand" href="{{ route('login') }}"><span class="brand-mark">A</span><span><strong>AetherWorkz</strong><small>CHROME POS</small></span></a>
        <span class="eyebrow">STAFF ACCESS</span>
        <h1>Welcome back.</h1>
        <p class="muted">Sign in to manage your point of sale workspace.</p>
        @if ($errors->any())
            <div class="notice error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login.store') }}" class="stack-form">
            @csrf
            <label>Username<input name="username" value="{{ old('username') }}" autocomplete="username" required autofocus></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <label class="check-label"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="button primary full-button" type="submit">Sign in <span>→</span></button>
        </form>
        <div class="login-foot">Protected staff workspace <span>·</span> AetherWorkz</div>
    </main>
</body>
</html>
