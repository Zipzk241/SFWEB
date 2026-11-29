@extends('products.layout')

@section('content')
    <h1>Товари</h1>

    <table border="1" cellpadding="6">
        <thead>
            <tr><th>Id</th><th>Назва</th><th>Ціна</th><th>Дії</th></tr>
        </thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>
                    <a href="{{ route('products.show', $product->id) }}">переглянути</a>
                    <a href="{{ route('products.edit', $product->id) }}">редагувати</a>
                    @include('products._delete', ['product' => $product])
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Записів немає</td></tr>
        @endforelse
        </tbody>
    </table>

    <p><a href="{{ route('products.create') }}">Створити новий</a></p>
@endsection
