@extends('layouts.app')
@section('title', 'Add user')
@section('heading', 'User accounts')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">TEAM ACCESS / NEW ACCOUNT</p><h2>Add a user</h2><p class="muted">Create secure sign-in credentials for your team.</p></div><a href="{{ route('users.index') }}" class="button secondary">← Back to users</a></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data" class="stack-form">@csrf @include('users.form', ['button' => 'Create account'])</form></section>
@endsection
