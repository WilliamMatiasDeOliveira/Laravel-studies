@extends('layouts.main_layout');
@section("title", "extends e data")

@section('content')
    <div class="display-1 text-center">
        <p>Hello world !</p>
    </div>

    {{-- dados enviados atraves do controller MainController->showView() --}}
    <h1>Nome : {{$nome}}  E-mail : {{$email}}</h1>
@endsection
