<?php

namespace App\Helpers;

class StringHelper
{
    public static function contarLetras($cadena, $resultado = [])
    {
        if (strlen($cadena) === 0) {
            return $resultado;
        }

        $letra = strtoupper($cadena[0]);

        if (ctype_alpha($letra)) {
            $resultado[$letra] = isset($resultado[$letra]) ? $resultado[$letra] + 1 : 1;
        }

        return self::contarLetras(substr($cadena, 1), $resultado);
    }
}
