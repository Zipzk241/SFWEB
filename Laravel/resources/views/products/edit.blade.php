@extends('products.layout')

@section('title', 'Редагування товару')

@section('content')
    <h1>Редагування товару #{{ $product->id }}</h1>

    <form method="POST" action="{{ route('products.update', $product->id) }}">
        @method('PUT')
        @include('products._form')
        <button>Оновити</button>
    </form>

    <p><a href="{{ route('products.index') }}">До списку</a></p>
@endsection
