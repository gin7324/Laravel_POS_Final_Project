@extends('layouts.app')
@section('title', 'Edit user')
@section('heading', 'User accounts')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">TEAM ACCESS / EDIT ACCOUNT</p><h2>Edit user</h2><p class="muted">Update {{ $user->full_name }}’s account details.</p></div><a href="{{ route('users.index') }}" class="button secondary">← Back to users</a></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data" class="stack-form">@csrf @method('PUT') @include('users.form', ['button' => 'Save changes'])</form></section>
@endsection
