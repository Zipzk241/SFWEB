@extends('crud.layout')

@section('content')
    <h1>{{ $title }}: {{ $item ? 'редагування #'.$item->id : 'новий запис' }}</h1>

    <form method="POST" action="{{ $item ? route("$route.update", $item) : route("$route.store") }}">
        @csrf
        @if ($item)
            @method('PUT')
        @endif

        @foreach ($fields as $name => $field)
            @php
                $value = $item?->{$name};
                if ($value instanceof \DateTimeInterface) {
                    $value = $value->format($field['type'] === 'date' ? 'Y-m-d' : 'Y-m-d\TH:i');
                }
                $value = old($name, $value);
            @endphp
            <p>
                <label>{{ $field['label'] }}<br>
                @if ($field['type'] === 'select')
                    <select name="{{ $name }}">
                        <option value="">— оберіть —</option>
                        @foreach ($field['options'] as $key => $option)
                            <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $option }}</option>
                        @endforeach
                    </select>
                @elseif ($field['type'] === 'textarea')
                    <textarea name="{{ $name }}">{{ $value }}</textarea>
                @else
                    <input type="{{ $field['type'] }}" name="{{ $name }}" value="{{ $value }}" @isset($field['step']) step="{{ $field['step'] }}" @endisset>
                @endif
                </label>
            </p>
        @endforeach

        <button>{{ $item ? 'Оновити' : 'Зберегти' }}</button>
    </form>

    @if ($item)
        @include('crud._delete')
    @endif
    <p><a href="{{ route("$route.index") }}">До списку</a></p>
@endsection
