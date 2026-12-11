<?php
require_once('../model/Estado.php');

class EstadoController {
    public function listar(): void {
        $estado = '';

        // si llega con $_GET['estado']
        if (isset($_GET['estado'])) {
            $estadoGet = $_GET['estado'];

            // opción "todas"/"todos": borramos la cookie
            if ($estadoGet === '') {
                setcookie(COOKIE_FILTRO, '', time() - 3600, '/');
                $estado = '';
            } elseif (in_array($estadoGet, Estado::ESTADOS, true)) {
                // es 'activo' o 'suspendido': guardamos la cookie por 7 días
                setcookie(COOKIE_FILTRO, $estadoGet, time() + COOKIE_FILTRO_DURACION);
                $estado = $estadoGet;
            }
        }

        // 2. si no llega por get, miramos si existe la cookie y si su valor es válido
        elseif (isset($_COOKIE[COOKIE_FILTRO])) {
            $estadoCookie = $_COOKIE[COOKIE_FILTRO];

            if (in_array($estadoCookie, Estado::ESTADOS, true)) {
                $estado = $estadoCookie;
            }
        }

        // aquí llamas a tu método del modelo pasando $estadosi $estado es '', devuelve todos; si es activo o suspendido, filtra por ese $estado
        // $listado = $this->modelo->obtenerPorEstado($estado)

        require_once __DIR__ . '/view/listar.php';
    }
}