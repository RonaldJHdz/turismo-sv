@extends('layouts.app')
@section('titulo', 'Contacto')

@section('contenido')
    <h1>Solicita más información</h1>

    @if (session('exito'))
        <div class="ok">{{ session('exito') }}</div>
    @endif

    <form class="panel" method="POST" action="{{ route('contacto.store') }}" novalidate>
        @csrf

        <label for="nombre">Nombre completo</label>
        <input id="nombre" name="nombre" value="{{ old('nombre') }}">
        @error('nombre') <div class="error">{{ $message }}</div> @enderror

        <label for="email">Correo electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="lugar_id">Destino de interés (opcional)</label>
        <select id="lugar_id" name="lugar_id">
            <option value="">-- Selecciona --</option>
            @foreach ($lugares as $l)
                <option value="{{ $l['id'] }}" @selected(old('lugar_id', $seleccion) == $l['id'])>{{ $l['titulo'] }}</option>
            @endforeach
        </select>

        <label for="mensaje">Mensaje</label>
        <textarea id="mensaje" name="mensaje" rows="5">{{ old('mensaje') }}</textarea>
        @error('mensaje') <div class="error">{{ $message }}</div> @enderror

        <p><button class="btn" type="submit">Enviar solicitud</button></p>
    </form>
@endsection
