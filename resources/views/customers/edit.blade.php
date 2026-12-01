@extends('layouts.app')
@section('title', 'Edit customer')
@section('heading', 'Customers')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">CUSTOMER DIRECTORY / EDIT PROFILE</p><h2>Edit customer</h2><p class="muted">Update {{ $customer->full_name }}’s profile.</p></div><a href="{{ route('customers.index') }}" class="button secondary">← Back to customers</a></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('customers.update', $customer) }}" class="stack-form">@csrf @method('PUT') @include('customers.form', ['button' => 'Save changes'])</form></section>
@endsection
