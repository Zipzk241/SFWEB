@extends('crud.layout')

@section('content')
    <h1>{{ $title }}</h1>

    <p><a href="{{ route("$route.create") }}">+ Додати</a></p>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                @foreach ($columns as $label)<th>{{ $label }}</th>@endforeach
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($items as $item)
            <tr>
                @foreach (array_keys($columns) as $column)
                    <td>@include('crud._value')</td>
                @endforeach
                <td>
                    <a href="{{ route("$route.show", $item) }}">переглянути</a>
                    <a href="{{ route("$route.edit", $item) }}">редагувати</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($columns) + 1 }}">Записів немає</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
