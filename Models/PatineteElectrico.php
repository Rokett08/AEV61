<?php
class PatineteElectrico extends Vehiculo
{
    private $bateria;

    public function __construct($matricula = "", $tarifaMinuto = 0.15, $disponible = true, $bateria = 100)
    {
        parent::__construct($matricula, $tarifaMinuto, $disponible);
        $this->setBateria($bateria);
    }

    public function getBateria()
    {
        return $this->bateria;
    }

    public function setBateria($bateria)
    {
        if ($bateria < 0) {
            $bateria = 0;
        }
        if ($bateria > 100) {
            $bateria = 100;
        }
        $this->bateria = $bateria;
    }

    public function calcularPrecio(int $minutos): float
    {
        return parent::calcularPrecio($minutos) + 1.00;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . " | Batería: $this->bateria%";
    }
}
