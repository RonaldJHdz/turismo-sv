<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Lugar;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    // GET /contacto
    public function create(Request $request)
    {
        return view('contacto', [
            'lugares'   => Lugar::all(),
            'seleccion' => $request->query('lugar'),
        ]);
    }

    // POST /contacto
    public function store(Request $request)
    {
        $validado = $request->validate([
            'nombre'   => ['required', 'string', 'min:3', 'max:100'],
            'email'    => ['required', 'email', 'max:150'],
            'lugar_id' => ['nullable', 'integer'],
            'mensaje'  => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'nombre.required'  => 'El nombre es obligatorio.',
            'email.required'   => 'El correo es obligatorio.',
            'email.email'      => 'Ingresa un correo válido.',
            'mensaje.required' => 'Escribe tu mensaje.',
            'mensaje.min'      => 'El mensaje debe tener al menos 10 caracteres.',
        ]);

        Contacto::guardar($validado);

        return redirect()->route('contacto.create')
            ->with('exito', '¡Gracias! Recibimos tu solicitud y te responderemos pronto.');
    }
}
