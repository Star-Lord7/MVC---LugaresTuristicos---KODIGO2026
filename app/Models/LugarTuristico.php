<?php

namespace App\Models;

class LugarTuristico
{
    private static function obtenerDatos(): array
    {
        $ruta = storage_path('app/data/lugares.json');

        $contenido = file_get_contents($ruta);

        return json_decode($contenido, true);
    }

    public static function todos(): array
    {
        return self::obtenerDatos();
    }

    public static function buscarPorId(int $id): ?array
    {
        $lugares = self::obtenerDatos();

        foreach ($lugares as $lugar) {
            if ($lugar['id'] === $id) {
                return $lugar;
            }
        }

        return null;
    }
}