@extends('products.layout')

@section('title', 'Новий товар')

@section('content')
    <h1>Новий товар</h1>

    <form method="POST" action="{{ route('products.store') }}">
        @include('products._form')
        <button>Зберегти</button>
    </form>

    <p><a href="{{ route('products.index') }}">До списку</a></p>
@endsection
