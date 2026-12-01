<?php

namespace App\Models;

use Illuminate\Support\Facades\File;

/**
 * MODELO (M): persiste los mensajes de contacto en un archivo JSON.
 */
class Contacto
{
    public static function rutaArchivo(): string
    {
        return storage_path('app/contactos.json');
    }

    public static function guardar(array $datos): array
    {
        $ruta = self::rutaArchivo();
        $registros = File::exists($ruta) ? (json_decode(File::get($ruta), true) ?: []) : [];

        $datos['id'] = count($registros) + 1;
        $datos['fecha'] = now()->toDateTimeString();
        $registros[] = $datos;

        File::ensureDirectoryExists(dirname($ruta));
        File::put($ruta, json_encode($registros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), true);

        return $datos;
    }
}
