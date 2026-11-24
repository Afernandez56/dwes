<?php
namespace Videoclub_examen\clases;

require_once "Soporte.php";
class Cliente
{
    /** @var Soporte[]*/
    private array $soportesAlquilados = [];
    private int $numSoportesAlquilados = 0;

    public function __construct(
        public string $nombre,
        private int $numero,
        private int $maxAlquilerConcurrente = 3
    )
    {

    }

    public function getNumSoportesAlquilados(): int
    {
        return $this->numSoportesAlquilados;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function setNumero(int $numero): void
    {
        $this->numero = $numero;
    }


    public function muestraResumen() : void {
        echo "<br>";
    }
}