<?php

namespace App\Http\Controllers;

use App\Models\Lugar;
use Illuminate\Http\Request;

/**
 * CONTROLADOR (C): recibe la petición, pide datos al Modelo
 * y entrega una Vista con esos datos.
 */
class LugarController extends Controller
{
    // GET /lugares
    public function index(Request $request)
    {
        $lugares = Lugar::filtrar(
            $request->query('q'),
            $request->query('departamento'),
            $request->query('categoria')
        );

        return view('lugares.index', [
            'lugares'       => $lugares,
            'departamentos' => Lugar::departamentos(),
            'categorias'    => Lugar::categorias(),
        ]);
    }

    // GET /lugares/{id}
    public function show(int $id)
    {
        $lugar = Lugar::find($id);

        abort_if($lugar === null, 404, 'El lugar turístico solicitado no existe.');

        return view('lugares.show', compact('lugar'));
    }
}
