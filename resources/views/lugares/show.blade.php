@extends('layouts.app')
@section('titulo', $lugar['titulo'])

@section('contenido')
    <p><a href="{{ route('lugares.index') }}">← Volver al catálogo</a></p>

    <div class="detalle">
        <section class="panel">
            <div style="font-size:4rem">{{ $lugar['icono'] }}</div>
            <h1>{{ $lugar['titulo'] }}</h1>
            <p>
                <span class="badge">{{ $lugar['categoria'] }}</span>
                <span class="badge">📍 {{ $lugar['departamento'] }}</span>
            </p>
            <p>{{ $lugar['descripcion'] }}</p>

            <h3>Información relevante</h3>
            <table>
                <tr><th>Ubicación</th><td>{{ $lugar['ubicacion'] }}</td></tr>
                <tr><th>Horario</th><td>{{ $lugar['horario'] }}</td></tr>
                <tr><th>Mejor época</th><td>{{ $lugar['mejor_epoca'] }}</td></tr>
            </table>

            <h3>Actividades</h3>
            <ul>
                @foreach ($lugar['actividades'] as $actividad)
                    <li>{{ $actividad }}</li>
                @endforeach
            </ul>
        </section>

        <aside class="panel">
            <h3 style="margin-top:0">Precios (USD)</h3>
            <table>
                <tr><th>Entrada</th><td>{{ $lugar['precios']['entrada'] > 0 ? '$'.number_format($lugar['precios']['entrada'], 2) : 'Gratis' }}</td></tr>
                <tr><th>Tour guiado</th><td>${{ number_format($lugar['precios']['tour_guiado'], 2) }}</td></tr>
                <tr><th>Parqueo</th><td>${{ number_format($lugar['precios']['estacionamiento'], 2) }}</td></tr>
            </table>
            <p class="muted" style="font-size:.85rem">Precios referenciales, sujetos a cambios.</p>
            <a class="btn" href="{{ route('contacto.create', ['lugar' => $lugar['id']]) }}">Solicitar información</a>
        </aside>
    </div>
@endsection
