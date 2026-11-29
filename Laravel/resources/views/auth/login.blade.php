@extends('crud.layout')

@section('content')
    <h1>Вхід</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p><input type="email" name="email" placeholder="Email" value="{{ old('email') }}"></p>
        <p><input type="password" name="password" placeholder="Пароль"></p>
        <button>Увійти</button>
    </form>
    <p><a href="{{ route('register') }}">Реєстрація</a></p>
@endsection
