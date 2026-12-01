<?php

namespace App\Models;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

/**
 * MODELO (M): capa de datos.
 * Encapsula el acceso al archivo JSON; el controlador no sabe
 * de dónde vienen los datos (JSON hoy, base de datos mañana).
 */
class Lugar
{
    public static function rutaArchivo(): string
    {
        return database_path('data/lugares.json');
    }

    /** Devuelve todos los lugares como colección. */
    public static function all(): Collection
    {
        $ruta = self::rutaArchivo();

        if (! File::exists($ruta)) {
            return collect();
        }

        $datos = json_decode(File::get($ruta), true);

        return collect(is_array($datos) ? $datos : []);
    }

    /** Busca un lugar por su id, o null si no existe. */
    public static function find(int $id): ?array
    {
        return self::all()->firstWhere('id', $id);
    }

    /** Filtra por texto, departamento y categoría. */
    public static function filtrar(?string $q, ?string $departamento, ?string $categoria): Collection
    {
        return self::all()
            ->when($q, fn ($c) => $c->filter(fn ($l) =>
                str_contains(mb_strtolower($l['titulo'].' '.$l['descripcion']), mb_strtolower($q))))
            ->when($departamento, fn ($c) => $c->where('departamento', $departamento))
            ->when($categoria, fn ($c) => $c->where('categoria', $categoria))
            ->values();
    }

    public static function departamentos(): Collection
    {
        return self::all()->pluck('departamento')->unique()->sort()->values();
    }

    public static function categorias(): Collection
    {
        return self::all()->pluck('categoria')->unique()->sort()->values();
    }
}
