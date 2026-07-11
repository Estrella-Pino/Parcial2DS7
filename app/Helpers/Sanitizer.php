<?php

class Sanitizer
{
    public static function limpiarTexto($valor)
    {
        $valor = trim($valor ?? '');
        $valor = strip_tags($valor);
        return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
    }

    public static function aTituloCaso($valor)
    {
        $valor = self::limpiarTexto($valor);
        $valor = mb_strtolower($valor, 'UTF-8');
        return mb_convert_case($valor, MB_CASE_TITLE, 'UTF-8');
    }

    public static function limpiarCorreo($valor)
    {
        $valor = trim($valor ?? '');
        return filter_var($valor, FILTER_SANITIZE_EMAIL);
    }

    public static function limpiarTelefono($valor)
    {
        $valor = trim($valor ?? '');
        return preg_replace('/[^0-9]/', '', $valor);
    }

    public static function limpiarDocumento($valor)
    {
        $valor = trim($valor ?? '');
        return preg_replace('/[^0-9\-]/', '', $valor);
    }

    public static function limpiarEntero($valor)
    {
        return (int) filter_var($valor, FILTER_SANITIZE_NUMBER_INT);
    }

    public static function limpiarNumero($valor)
    {
        $valor = trim($valor ?? '');
        return filter_var($valor, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }
}