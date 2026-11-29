@extends('crud.layout')

@section('content')
    <h1>{{ $title }}</h1>

    @if (in_array(request()->attributes->get('role'), ['manager', 'admin']))
        <p><a href="{{ route("$route.create") }}">+ Додати</a></p>
    @endif

    <form method="get">
        @foreach ($filters as $filter)
            <input name="{{ $filter }}" placeholder="{{ $filter }}" value="{{ request($filter) }}" size="10">
        @endforeach
        <select name="itemsPerPage">
            @foreach ([5, 10, 20, 50] as $n)
                <option value="{{ $n }}" @selected($perPage == $n)>{{ $n }}</option>
            @endforeach
        </select>
        <button>Фільтрувати</button>
        <a href="{{ route("$route.index") }}">Скинути</a>
    </form>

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
                    @if (in_array(request()->attributes->get('role'), ['manager', 'admin']))
                        <a href="{{ route("$route.edit", $item) }}">редагувати</a>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($columns) + 1 }}">Записів немає</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $items->links() }}
@endsection
