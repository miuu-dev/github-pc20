<?php

declare(strict_types=1);

/** Control de servidor: genera una tabla HTML a partir de datos (RA5-c). */
class TablaHtml
{
    private array $columnas = [];   // título => función que obtiene el valor

    /** Añade una columna. $valor recibe el objeto de la fila y devuelve el texto. */
    public function columna(string $titulo, callable $valor): self
    {
        $this->columnas[$titulo] = $valor;
        return $this;                   // permite encadenar llamadas
    }

    /** Devuelve el HTML de la tabla para la lista de objetos recibida. */
    public function render(array $filas): string
    {
        if (empty($filas)) {
            return '<p>No hay datos que mostrar.</p>';
        }
        $html = '<table class="tabla"><thead><tr>';
        foreach (array_keys($this->columnas) as $titulo) {
            $html .= '<th>' . e($titulo) . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        foreach ($filas as $fila) {
            $html .= '<tr>';
            foreach ($this->columnas as $valor) {
                $html .= '<td>' . e((string) $valor($fila)) . '</td>';   // siempre escapado
            }
            $html .= '</tr>';
        }
        return $html . '</tbody></table>';
    }
}
