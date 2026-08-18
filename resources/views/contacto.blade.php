@extends('layouts.app')

@section('title', 'Contacto')

@section('content')

<div class="container">

    <h1>Contacto</h1>

    <p class="descripcion">
        Completa el formulario para solicitar más información sobre nuestros destinos turísticos.
    </p>

    @if (isset($mensajeExito))
        <div class="exito">
            {{ $mensajeExito }}
        </div>
    @endif

    <form action="{{ route('contacto.enviar') }}" method="POST">

        @csrf

        <div class="campo">
            <label for="nombre">Nombre</label>

            <input
                type="text"
                id="nombre"
                name="nombre"
                value="{{ old('nombre') }}"
            >

            @error('nombre')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="correo">Correo electrónico</label>

            <input
                type="email"
                id="correo"
                name="correo"
                value="{{ old('correo') }}"
            >

            @error('correo')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="mensaje">Mensaje</label>

            <textarea
                id="mensaje"
                name="mensaje"
            >{{ old('mensaje') }}</textarea>

            @error('mensaje')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">
            Enviar solicitud
        </button>

    </form>

</div>

@endsection