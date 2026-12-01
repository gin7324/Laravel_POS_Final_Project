@extends('layouts.app')
@section('title', 'Edit staff')
@section('heading', 'Staff accounts')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">TEAM ACCESS / EDIT ACCOUNT</p><h2>Edit staff member</h2><p class="muted">Update {{ $member->full_name }}’s account details.</p></div><a href="{{ route('staff.index') }}" class="button secondary">← Back to staff</a></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('staff.update', $member) }}" enctype="multipart/form-data" class="stack-form">@csrf @method('PUT') @include('staff.form', ['button' => 'Save changes'])</form></section>
@endsection
