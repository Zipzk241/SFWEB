<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }} — Готель</title>
</head>
<body>
    <nav>
        <a href="{{ route('room-types.index') }}">Типи номерів</a> |
        <a href="{{ route('rooms.index') }}">Номери</a> |
        <a href="{{ route('clients.index') }}">Клієнти</a> |
        <a href="{{ route('bookings.index') }}">Бронювання</a> |
        <a href="{{ route('payments.index') }}">Оплати</a>
    </nav>
    @if (request()->attributes->get('role'))
        <p>{{ request()->attributes->get('email') }} ({{ request()->attributes->get('role') }}) | <a href="{{ route('logout') }}">Вийти</a></p>
    @endif
    <hr>

    @if ($errors->any())
        <ul style="color: red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('content')
</body>
</html>
