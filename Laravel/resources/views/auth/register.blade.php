@extends('crud.layout')

@section('content')
    <h1>Реєстрація</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <p><input name="name" placeholder="Ім'я" value="{{ old('name') }}"></p>
        <p><input type="email" name="email" placeholder="Email" value="{{ old('email') }}"></p>
        <p><input type="password" name="password" placeholder="Пароль"></p>
        <button>Зареєструватися</button>
    </form>
    <p><a href="{{ route('login') }}">Вхід</a></p>
@endsection
