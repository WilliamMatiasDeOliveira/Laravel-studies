@extends('layouts.main_layout')
@section('title', 'Introdução ao blade')

@section('content')
    {{-- exibir uma variavel --}}
    {{-- {{ $name }} --}}

    {{-- ============================================================ --}}
    {{-- diretiva @if --}}
    {{-- ============================================================ --}}

    {{--
    @if ($value > 10)
        <p>O valor é maior que 10</p>
    @elseif ($value < 10)
        <p>O valor é menor que 10</p>
    @else
        <p>O valor é igual a 100</p>
    @endif
    --}}

    {{-- ============================================================ --}}
    {{-- diretiva switch --}}
    {{-- ============================================================ --}}

    {{--
    @switch($value)
        @case(100)
            <p>O valor é 100</p>
            @break
        @case(200)
            <p>O valor é 200</p>
            @break
        @default
            <p>O valor é diferente de 100 e 200</p>
    @endswitch
    --}}

    {{-- ============================================================ --}}
    {{-- diretiva @empty --}}
    {{-- ============================================================ --}}

    {{-- @empty($value)
        <p>O value esta vazio</p>
    @else
        <p>O value é {{ $value }}</p>
    @endempty --}}

    {{-- ============================================================ --}}
    {{-- diretiva @isset --}}
    {{-- ============================================================ --}}

    {{-- @isset($value)
            <p>Existe o value</p>
        @else
            <p>Não exite o value</p>
        @endisset --}}

    {{-- ============================================================ --}}
    {{-- diretiva @unless --}}
    {{-- ============================================================ --}}

    <!--Se esta condição for verdadeira não execute este trecho-->
    {{-- @unless ($value == 100)
        <p>O value é igual a 100</p>
    @endunless --}}

    {{-- ============================================================ --}}
    {{-- diretiva @for --}}
    {{-- ============================================================ --}}

    {{-- @for ($i = 0; $i < 5; $i++)
        <h1>{{ $i }}</h1>
    @endfor --}}

    {{-- ============================================================ --}}
    {{-- diretiva @foreach --}}
    {{-- ============================================================ --}}

    {{-- @foreach ($citys as $city)
        <h1>{{ $city }}</h1>
    @endforeach --}}

    {{-- ============================================================ --}}
    {{-- diretiva @forelse --}}
    {{-- ============================================================ --}}

    {{-- @forelse ($names as $name)
        <h1>{{ $name }}</h1>
    @empty
        <h1>Names esta vazio</h1>
    @endforelse --}}

    {{-- ============================================================ --}}
    {{-- diretiva @while --}}
    {{-- ============================================================ --}}

    {{-- @while ($indice < 5)
        <h1>{{ $indice++ }}</h1>
    @endwhile --}}

    {{-- ============================================================ --}}
    {{-- diretiva @break @continue --}}
    {{-- ============================================================ --}}

    {{-- @for ($i = 0; $i < 10; $i++)
        @if ($i == 3)
            @continue
        @endif

        <h1>{{ $i }}</h1>

        @if ($i == 7)
            @break
        @endif
    @endfor --}}

    {{-- ============================================================ --}}
    {{-- renderizar uma variavel com formatação de tags --}}
    {{-- ============================================================ --}}

    {{-- @php
        $variavel = "<h1 class='text-warning display-1'>João</h1>";
    @endphp
    <!--Assim ira mostrar as tags utilizadas-->
    {{$variavel}}

    <!--Assim não ira mostrar as tags utilizadas-->
    {!! $variavel !!} --}}

    {{-- ============================================================ --}}
    {{-- definir para o blade se vc esta em ambiente de produção ou desenvolvimento --}}
    {{-- o estado do ambiente devera ser alterado no .ENV -> APP_ENV --}}
    {{-- ============================================================ --}}

    {{-- @production
        <h1>Estou em ambiente de produção</h1>
    @else
        <h1>Não estou em produção</h1>
    @endproduction --}}

    {{-- ============================================================ --}}
    {{-- apresentando uma @sesssion --}}
    {{-- ============================================================ --}}

    <!--se existir a variavel $data-->
    {{-- @session('data')
        @php
            print_r(session('data'));
            session()->forget('data'); //comando para limpar a session
        @endphp
    @endsession --}}

@endsection
