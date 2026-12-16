<?php

declare(strict_types=1);

/**
 * Objeto de servidor que genera la presentación (RA5-c).
 * Une cabecera + vista concreta + pie, pasando los datos del controlador.
 */
class Vista
{
    /**
     * @param string $vista  Ruta dentro de views/ sin ".php" (p. ej. "incidencias/listado")
     * @param array  $datos  Variables que estarán disponibles en la vista
     */
    public static function render(string $vista, array $datos = []): void
    {
        $fichero = __DIR__ . '/../views/' . $vista . '.php';
        if (!is_file($fichero)) {
            throw new RuntimeException("La vista $vista no existe");
        }
        extract($datos);              // ['incidencias' => [...]] pasa a ser $incidencias
        $flash = obtenerFlash();      // mensaje pendiente de la página anterior
        require __DIR__ . '/../views/layout/cabecera.php';
        require $fichero;
        require __DIR__ . '/../views/layout/pie.php';
    }
}
