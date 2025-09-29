<?php
//Semana 1 Dia 5
for ($i = 1; $i <= 5; $i++) {
   echo "Soldado en fila número $i<br>";
}
$x = 1;
while ($x <= 3) {
   echo "Entrenando soldado $x<br>";
   $x++;
}
$armas = ["Espada", "Arco", "Lanza"];
foreach ($armas as $arma) {
   echo "Arma disponible: $arma<br>" . "<br>";
}
?>

<?php
// Semana 1 Dia 5 RETO
echo "RETO: Haz un bucle for que muestre los numeros del 1 al 10" . "<br>";
for ($Num = 1; $Num <= 10; $Num++) {
   echo "Numero $Num<br>";
}
echo "<br>"
?>