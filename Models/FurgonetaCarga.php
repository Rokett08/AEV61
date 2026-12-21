<?php
class FurgonetaCarga extends Vehiculo
{
    private $kgCargados;

    public function __construct($matricula = "", $tarifaMinuto = 0.15, $disponible = true, $kgCargados = 0)
    {
        parent::__construct($matricula, $tarifaMinuto, $disponible);
        $this->setKgCargados($kgCargados);
    }

    public function getKgCargados()
    {
        return $this->kgCargados;
    }

    public function setKgCargados($kg)
    {
        $this->kgCargados = $kg;
    }

    public function cargar(float $kg): void
    {
        if ($kg < 0) {
            $kg = 0;
        }
        $this->kgCargados += $kg;
    }

    public function calcularPrecio(int $minutos): float
    {
        return parent::calcularPrecio($minutos) + $this->kgCargados * 0.02;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . " | Carga: $this->kgCargados kg";
    }
}
