@extends('layouts.main')

@section('title')
    About page
@endsection

@section('content')

    <h1>About page</h1>
    <form action="{{route('contact')}}" method="POST" style="display: flex;
                                                   flex-direction: column;
                                                   width: 200px">
        @csrf
        <label for="name">Имя</label>
        <input type="text" placeholder="Введите имя" name="name" id="name">

        <label for="email">email</label>
        <input type="text" placeholder="Введите email" name="email" id="email">

        <label for="subject">subject</label>
        <input type="text" placeholder="Введите subject" name="subject" id="subject">

        <label for="message">message</label>
        <textarea name="message" id="message" placeholder="введите message"></textarea>

        <button type="submit">отправить</button>


    </form>

@endsection
