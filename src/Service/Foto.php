<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;

// Guarda las fotos que suben los usuarios (perfiles, coches e informes).
//
// La extensión que manda el navegador no es de fiar: sin comprobarla en el
// servidor se podría subir un .php a public/ y ejecutarlo. Por eso se valida
// contra una lista blanca y se comprueba además el tipo real del archivo.
class Foto
{
    private const EXTENSIONES = ['jpg', 'jpeg', 'png', 'webp'];
    private const MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    // Devuelve la ruta web relativa (p. ej. "img/68f3a1b2c4d5e.jpg") o null si falla.
    public static function guardar(UploadedFile $foto, string $carpeta, string $dirProyecto): ?string
    {
        $extension = strtolower($foto->getClientOriginalExtension());

        if (!in_array($extension, self::EXTENSIONES, true)) {
            return null;
        }

        // getMimeType() mira el contenido del archivo, no lo que dice el navegador.
        if (!in_array($foto->getMimeType(), self::MIMES, true)) {
            return null;
        }

        $rutaWeb = $carpeta . '/' . uniqid() . '.' . $extension;
        $rutaFisica = $dirProyecto . '/public/' . $rutaWeb;

        try {
            $foto->move(dirname($rutaFisica), basename($rutaFisica));
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }

        return $rutaWeb;
    }
}
