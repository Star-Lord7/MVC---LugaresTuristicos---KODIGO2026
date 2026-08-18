@extends('layouts.app')

@section('title', 'Destinos turísticos')

@section('content')

<div class="container">

    <h1>Destinos turísticos de El Salvador</h1>

    <p class="descripcion">
        Explora algunos de los principales lugares turísticos de El Salvador.
    </p>

    <div class="lugares">

        @foreach ($lugares as $lugar)

            <div class="card">

                <h2>{{ $lugar['titulo'] }}</h2>

                <p>
                    <strong>Departamento:</strong>
                    {{ $lugar['departamento'] }}
                </p>

                <p>
                    <strong>Categoría:</strong>
                    {{ $lugar['categoria'] }}
                </p>

                <p>
                    <strong>Precio:</strong>
                    @if ($lugar['precio'] == 0)
                        Gratis
                    @else
                        ${{ number_format($lugar['precio'], 2) }}
                    @endif
                </p>

                <a
                    href="{{ route('lugares.show', $lugar['id']) }}"
                    class="boton"
                >
                    Ver detalles
                </a>

            </div>

        @endforeach

    </div>

</div>

@endsection