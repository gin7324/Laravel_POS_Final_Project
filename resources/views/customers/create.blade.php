@extends('layouts.app')
@section('title', 'Add customer')
@section('heading', 'Customers')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">CUSTOMER DIRECTORY / NEW PROFILE</p><h2>Add a customer</h2><p class="muted">Create a profile for a returning customer.</p></div><a href="{{ route('customers.index') }}" class="button secondary">← Back to customers</a></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('customers.store') }}" class="stack-form">@csrf @include('customers.form', ['button' => 'Create customer'])</form></section>
@endsection
