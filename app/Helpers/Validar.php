<?php

class Validar
{
    public static function identidad($identidad)
    {
        return preg_match('/^[0-9]{1,2}-[0-9]{1,4}-[0-9]{1,4}$/', $identidad);
    }

    public static function correo($correo)
    {
        if (empty($correo)) return false;
        return filter_var($correo, FILTER_VALIDATE_EMAIL);
    }

    public static function telefono($telefono)
    {
        $digitos = preg_replace('/\D/', '', $telefono);
        return strlen($digitos) == 8;
    }

    public static function salario($salario)
    {
        return is_numeric($salario) && $salario > 0;
    }

    public static function edad($edad)
    {
        return is_numeric($edad) && $edad >= 18;
    }

    public static function esRequerido($valor)
    {
        return trim($valor) !== '';
    }
}