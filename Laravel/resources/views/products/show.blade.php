@extends('products.layout')

@section('title', $product->name)

@section('content')
    <h1>{{ $product->name }}</h1>

    <p><b>Id:</b> {{ $product->id }}</p>
    <p><b>Опис:</b> {{ $product->description }}</p>
    <p><b>Ціна:</b> {{ $product->price }}</p>

    <a href="{{ route('products.edit', $product->id) }}">Редагувати</a>
    @include('products._delete')

    <p><a href="{{ route('products.index') }}">До списку</a></p>
@endsection
