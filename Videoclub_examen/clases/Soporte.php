<?php
namespace Videoclub_examen\clases;
class Soporte
{
    private static float $IVA = 0.21;

    public function __construct(
        public string $titulo,
        protected int $numero,
        private float $precio
    )
    {}

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getPrecio(): float
    {
        return round($this->precio,2);
    }

    public function getPrecioConIva() : float
    {
        return round($this->getPrecio() + ($this->getPrecio() * self::$IVA),2);
    }

    public function muestraResumen() : void
    {
        echo "<br>El soporte $this->titulo tiene un precio con IVA de {$this->getPrecioConIva()} ";
    }

}
