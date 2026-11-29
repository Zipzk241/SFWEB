@extends('crud.layout')

@section('content')
    <h1>{{ $title }}: #{{ $item->id }}</h1>

    <table border="1" cellpadding="6">
        @foreach ($columns as $column => $label)
            <tr><th>{{ $label }}</th><td>@include('crud._value')</td></tr>
        @endforeach
    </table>

    @if (in_array(request()->attributes->get('role'), ['manager', 'admin']))
        <p><a href="{{ route("$route.edit", $item) }}">Редагувати</a></p>
    @endif
    @if (request()->attributes->get('role') == 'admin')
        @include('crud._delete')
    @endif
    <p><a href="{{ route("$route.index") }}">До списку</a></p>
@endsection
