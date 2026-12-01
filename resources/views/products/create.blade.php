@extends('layouts.app')
@section('title', 'Add product')
@section('heading', 'Products')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">CATALOGUE / NEW ITEM</p><h2>Add a product</h2><p class="muted">Create a new item in your store catalogue.</p></div><a href="{{ route('products.index') }}" class="button secondary">← Back to products</a></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="stack-form">@csrf @include('products.form', ['button' => 'Create product'])</form></section>
@endsection
