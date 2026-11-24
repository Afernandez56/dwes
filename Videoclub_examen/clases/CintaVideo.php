<?php
namespace Videoclub_examen\clases;

require_once "Soporte.php";

class CintaVideo extends Soporte
{

    public function __construct(
        string $titulo,
        int $numero,
        float $precio,
        private int $duracion
    )
    {
        parent::__construct($titulo, $numero, $precio);
    }


    public function muestraResumen() : void
{
    parent::muestraResumen();
    echo "<br> Es una cinta de vídeo y tiene una duración de $this->duracion";
}
}