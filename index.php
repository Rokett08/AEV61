<?php
require "autoload.php";

$furgoneta = new FurgonetaCarga("5678DEF", 0.40);
$furgoneta->cargar(100);
$furgoneta->cargar(-20);

$flota = [
    new PatineteElectrico("1234ABC", 0.20, true, 80),
    new PatineteElectrico("", 0.05, true, 150),
    $furgoneta,
];

foreach ($flota as $vehiculo) {
    echo $vehiculo->getInfo() . "<br>";
    echo "Precio 30 min: " . $vehiculo->calcularPrecio(30) . " €<br><br>";
}

$flota[0]->marcarOcupado();
echo "Tras marcarOcupado: " . $flota[0]->getInfo() . "<br>";
$flota[0]->liberar();
echo "Tras liberar: " . $flota[0]->getInfo() . "<br>";