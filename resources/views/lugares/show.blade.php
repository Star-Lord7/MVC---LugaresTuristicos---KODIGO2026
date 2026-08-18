@extends('layouts.app')

@section('title', $lugar['titulo'])

@section('content')

<div class="container">

    <div class="detalle">

        <h1>{{ $lugar['titulo'] }}</h1>

        <p>
            <strong>Departamento:</strong>
            {{ $lugar['departamento'] }}
        </p>

        <p>
            <strong>Categoría:</strong>
            {{ $lugar['categoria'] }}
        </p>

        <p>
            <strong>Ubicación:</strong>
            {{ $lugar['ubicacion'] }}
        </p>

        <p>
            <strong>Precio:</strong>

            @if ($lugar['precio'] == 0)
                Gratis
            @else
                ${{ number_format($lugar['precio'], 2) }}
            @endif

        </p>

        <p>
            <strong>Horario:</strong>
            {{ $lugar['horario'] }}
        </p>

        <p>
            <strong>Descripción:</strong>
        </p>

        <p>
            {{ $lugar['descripcion'] }}
        </p>

        <a href="{{ route('lugares.index') }}" class="boton">
            Volver a destinos
        </a>

    </div>

</div>

@endsection