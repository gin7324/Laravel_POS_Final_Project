@extends('layouts.app')
@section('title', 'Customer details')
@section('heading', 'Customers')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">CUSTOMER DIRECTORY / PROFILE</p><h2>{{ $customer->full_name }}</h2><p class="muted">Customer profile and transaction summary.</p></div><div class="intro-actions"><a class="button secondary" href="{{ route('customers.index') }}">← Back to customers</a><a class="button primary" href="{{ route('customers.edit', $customer) }}">Edit customer</a></div></div>
    <section class="panel detail-panel">
        <div class="panel-heading"><div><span class="eyebrow">CUSTOMER DETAILS</span><h3>Profile information</h3></div><span class="avatar avatar-fallback">{{ strtoupper(substr($customer->full_name, 0, 1)) }}</span></div>
        <dl class="detail-grid">
            <div><dt>Full name</dt><dd>{{ $customer->full_name }}</dd></div>
            <div><dt>Email address</dt><dd>{{ $customer->email }}</dd></div>
            <div><dt>Phone number</dt><dd>{{ $customer->phone ?: '—' }}</dd></div>
            <div><dt>Transactions</dt><dd>{{ number_format($customer->sales_count) }}</dd></div>
            <div><dt>Customer since</dt><dd>{{ $customer->created_at->format('M j, Y') }}</dd></div>
        </dl>
    </section>
@endsection
