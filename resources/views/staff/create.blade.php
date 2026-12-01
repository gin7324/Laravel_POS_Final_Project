@extends('layouts.app')
@section('title', 'Add staff')
@section('heading', 'Staff accounts')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">TEAM ACCESS / NEW ACCOUNT</p><h2>Add a staff member</h2><p class="muted">Create secure sign-in credentials for your team.</p></div><a href="{{ route('staff.index') }}" class="button secondary">← Back to staff</a></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('staff.store') }}" enctype="multipart/form-data" class="stack-form">@csrf @include('staff.form', ['button' => 'Create account'])</form></section>
@endsection
