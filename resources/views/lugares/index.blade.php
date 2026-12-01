@extends('layouts.app')
@section('titulo', 'Destinos turísticos')

@section('contenido')
    <h1>Explora los destinos de El Salvador</h1>
    <p class="muted">{{ $lugares->count() }} destino(s) encontrados</p>

    <form method="GET" action="{{ route('lugares.index') }}" class="filtros">
        <input type="text" name="q" placeholder="Buscar por nombre o descripción" value="{{ request('q') }}">
        <select name="departamento">
            <option value="">Todos los departamentos</option>
            @foreach ($departamentos as $d)
                <option value="{{ $d }}" @selected(request('departamento') === $d)>{{ $d }}</option>
            @endforeach
        </select>
        <select name="categoria">
            <option value="">Todas las categorías</option>
            @foreach ($categorias as $c)
                <option value="{{ $c }}" @selected(request('categoria') === $c)>{{ $c }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Filtrar</button>
        <a class="btn sec" href="{{ route('lugares.index') }}">Limpiar</a>
    </form>

    <div class="grid">
        @forelse ($lugares as $lugar)
            <article class="card">
                <div class="img">{{ $lugar['icono'] }}</div>
                <div class="body">
                    <span class="badge">{{ $lugar['categoria'] }}</span>
                    <h3 style="margin:0">{{ $lugar['titulo'] }}</h3>
                    <span class="muted">📍 {{ $lugar['departamento'] }}</span>
                    <p style="margin:0">{{ \Illuminate\Support\Str::limit($lugar['descripcion'], 100) }}</p>
                    <strong>
                        Entrada:
                        {{ $lugar['precios']['entrada'] > 0 ? '$'.number_format($lugar['precios']['entrada'], 2) : 'Gratis' }}
                    </strong>
                    <a class="btn" style="margin-top:auto;text-align:center" href="{{ route('lugares.show', $lugar['id']) }}">Ver detalle</a>
                </div>
            </article>
        @empty
            <p>No se encontraron destinos con esos filtros.</p>
        @endforelse
    </div>
@endsection
