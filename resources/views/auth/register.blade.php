<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account · AetherWorkz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand login-brand" href="{{ route('login') }}"><span class="brand-mark">A</span><span><strong>AetherWorkz</strong><small>CHROME POS</small></span></a>
        <span class="eyebrow">NEW ACCOUNT</span>
        <h1>Join the workspace.</h1>
        <p class="muted">Create an account to access your point of sale workspace.</p>
        @if ($errors->any())<div class="notice error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('register') }}" class="stack-form">
            @csrf
            <label>Full name<input name="full_name" value="{{ old('full_name') }}" maxlength="100" autocomplete="name" required autofocus></label>
            <label>Username<input name="username" value="{{ old('username') }}" maxlength="50" autocomplete="username" required></label>
            <label>Password<input type="password" name="password" minlength="8" autocomplete="new-password" required></label>
            <label>Confirm password<input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></label>
            <button class="button primary full-button" type="submit">Create account <span>→</span></button>
        </form>
        <p class="login-register">Already have an account? <a class="text-link" href="{{ route('login') }}">Sign in</a></p>
        <div class="login-foot">Protected staff workspace <span>·</span> AetherWorkz</div>
    </main>
</body>
</html>
