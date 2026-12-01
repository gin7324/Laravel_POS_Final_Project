@extends('layouts.app')
@section('title', 'Edit product')
@section('heading', 'Products')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">CATALOGUE / EDIT ITEM</p><h2>Edit product</h2><p class="muted">Update {{ $product->name }} in your catalogue.</p></div><a href="{{ route('products.index') }}" class="button secondary">← Back to products</a></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="stack-form">@csrf @method('PUT') @include('products.form', ['button' => 'Save changes'])</form></section>
@endsection
