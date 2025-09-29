<?php
//Semana 1 Dia 3
$a = 10;
$b = 5;
echo "Suma: " . ($a + $b) . "<br>";
echo "Resta: " . ($a - $b) . "<br>";
echo "Multiplicación: " . ($a * $b) . "<br>";
echo "División: " . ($a / $b) . "<br>";
echo "Módulo: " . ($a % $b) . "<br>";
echo ($a > $b) ? "A es mayor<br>" : "B es mayor o igual<br>";
echo ($a == 10) ? "A es igual a 10<br>" : "A no es 10<br>";
$cond1 = true;
$cond2 = false;
echo ($cond1 && $cond2) ? "Ambas son verdaderas<br><br>" : "No son ambas verdaderas<br><br>";
echo ($cond1 || $cond2) ? "Al menos una es verdadera<br><br>" : "Ninguna es verdadera<br><br>";
?>

<?php //Calcular el area de un rectangulo
//Semana 1 Dia 3 RETO
echo "RETO: Crea un programa que calcule el area de un rectangulo usando variables base y altura." . "<br>";
$base = 15;
$altura = 20;

echo "Base: " . $base . "<br>";
echo "Altura: " . $altura . "<br>";

echo "Area del rectangulo: " . ($base * $altura) . "<br>" . "<br>";
?>