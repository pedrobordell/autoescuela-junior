<?php

namespace App\Service;

// ENCRYPTION_KEY en .env

class Crypto
{
    private const CIPHER = 'aes-256-cbc';

    // AES-256 necesita una clave de exactamente 32 bytes. Como la clave del .env
    // puede tener cualquier longitud, la derivamos siempre con SHA-256.
    private static function key(): string
    {
        $clave = $_ENV['ENCRYPTION_KEY'] ?? $_SERVER['ENCRYPTION_KEY'] ?? '';
        return hash('sha256', $clave, true);
    }

    public static function encriptar(string $valor): string
    {
        $longitudIv = openssl_cipher_iv_length(self::CIPHER);
        $iv = random_bytes($longitudIv);
        $encriptado = openssl_encrypt($valor, self::CIPHER, self::key(), OPENSSL_RAW_DATA, $iv);

        if ($encriptado === false) {
            throw new \RuntimeException('No se ha podido cifrar el valor.');
        }

        // El IV siempre ocupa los primeros 16 bytes, así que no hace falta separador
        // (usar uno era un fallo: el IV es binario y podía contenerlo).
        return base64_encode($iv . $encriptado);
    }

    // Devuelve null si el valor no se puede descifrar (clave distinta, dato corrupto...)
    // para que quien llame decida qué hacer, en vez de reventar la página.
    public static function desencriptar(string $valor): ?string
    {
        $raw = base64_decode($valor, true);
        $longitudIv = openssl_cipher_iv_length(self::CIPHER);

        if ($raw === false || strlen($raw) <= $longitudIv) {
            return null;
        }

        $iv = substr($raw, 0, $longitudIv);
        $encriptado = substr($raw, $longitudIv);
        $descifrado = openssl_decrypt($encriptado, self::CIPHER, self::key(), OPENSSL_RAW_DATA, $iv);

        return $descifrado === false ? null : $descifrado;
    }
}
