@extends('layouts.app')
@section('title', 'User details')
@section('heading', 'User accounts')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">TEAM ACCESS / ACCOUNT</p><h2>{{ $user->full_name }}</h2><p class="muted">User account and transaction summary.</p></div><div class="intro-actions"><a href="{{ route('users.index') }}" class="button secondary">← Back to users</a><a href="{{ route('users.edit', $user) }}" class="button primary">Edit user</a></div></div>
    <section class="panel detail-panel">
        <div class="panel-heading"><div><span class="eyebrow">ACCOUNT DETAILS</span><h3>Profile information</h3></div>@if($user->avatar)<img class="avatar detail-avatar" src="{{ Storage::url($user->avatar) }}" alt="{{ $user->full_name }}">@else<span class="avatar avatar-fallback">{{ strtoupper(substr($user->full_name, 0, 1)) }}</span>@endif</div>
        <dl class="detail-grid">
            <div><dt>Full name</dt><dd>{{ $user->full_name }}</dd></div>
            <div><dt>Username</dt><dd>{{ '@'.$user->username }}</dd></div>
            <div><dt>Sales recorded</dt><dd>{{ number_format($user->sales_count) }}</dd></div>
            <div><dt>Member since</dt><dd>{{ $user->created_at->format('M j, Y') }}</dd></div>
        </dl>
    </section>
@endsection
