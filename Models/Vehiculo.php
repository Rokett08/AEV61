<?php
class Vehiculo
{
    protected $matricula;
    protected $tarifaMinuto;
    protected $disponible;

    public function __construct($matricula, $tarifaMinuto, $disponible = true)
    {
        $this->setMatricula($matricula);
        $this->setTarifaMinuto($tarifaMinuto);
        $this->setDisponible($disponible);
    }

    public function getMatricula()
    {
        return $this->matricula;
    }

    public function setMatricula($matricula)
    {
        if (empty($matricula)) {
            $matricula = "0000AAA";
        }
        $this->matricula = $matricula;
    }

    public function getTarifaMinuto()
    {
        return $this->tarifaMinuto;
    }

    public function setTarifaMinuto($tarifa)
    {
        if ($tarifa < 0.15) {
            $tarifa = 0.15;
        }
        $this->tarifaMinuto = $tarifa;
    }

    public function getDisponible()
    {
        return $this->disponible;
    }

    public function setDisponible($disponible)
    {
        $this->disponible = $disponible;
    }

    public function calcularPrecio(int $minutos): float
    {
        return $this->tarifaMinuto * $minutos;
    }

    public function marcarOcupado(): void
    {
        $this->disponible = false;
    }

    public function liberar(): void
    {
        $this->disponible = true;
    }

    public function getInfo(): string
    {
        $estado = $this->disponible ? "disponible" : "ocupado";
        return "Matrícula: $this->matricula | Estado: $estado | Tarifa: $this->tarifaMinuto €/min";
    }
}
