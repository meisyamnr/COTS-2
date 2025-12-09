@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @isset($product) @method('PUT') @endisset

        <input name="name" value="{{ old('name', $product->name ?? '') }}">
        @error('name')<p>{{ $message }}</p>@enderror

        <input name="price" type="number" value="{{ old('price', $product->price ?? '') }}">
        <input name="stock" type="number" value="{{ old('stock', $product->stock ?? '') }}">
        <textarea name="description">{{ old('description', $product->description ?? '') }}</textarea>

        <button>Simpan</button>
    </form>
@endsection