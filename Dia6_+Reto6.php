<?php
// Semana 1 Dia 6
function saludo() {
   echo "¡Bienvenido al Bootcamp, soldado! <br>";
}

function disparar($arma) {
   echo "Disparando con $arma <br>";
}

function sumar($a, $b) {
   return $a + $b;
}

saludo();
disparar("espada laser");
echo "La suma es: " . sumar(5, 7) . "<br>" . "<br>";
?>

<?php
// VARIABLES
//Semana 1 Dia 2
echo "Variables que se van a repetir del dia 2 semana 1 para el reto del dia 6:" . "<br>";
$nombre = "Jaimito";
$rango = "Soldado basico";

//resultados de las variables
echo "Nombre: " . $nombre . "<br>";
echo "Rango: " . $rango . "<br>" . "<br>";
?>

<?php
//Semana 1 Dia 6 RETO
echo "RETO:  Crea una función llamada presentacion que reciba nombre y rango, y muestre: Soy NOMBRE, rango RANGO, listo para la batalla." . "<br>";
function Name($nombre) {
   echo "Mi nombre es: $nombre <br>";
}

function Rango($rango) {
   echo "Mi rango es: $rango <br>" . "<br>";
}

echo "repeticion de datos del soldado: <br>";
Name($nombre);
Rango($rango);
?>