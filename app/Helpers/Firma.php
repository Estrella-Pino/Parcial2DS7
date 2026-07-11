<?php
// app/Helpers/Firma.php
class Firma
{
    private static $carpetaLlaves = __DIR__ . '/../llaves/';
    
    public static function firmar($datos)
    {
        // Generar firma con OpenSSL
    }
    
    public static function verificar($datos, $firma)
    {
        // Verificar firma
    }
}