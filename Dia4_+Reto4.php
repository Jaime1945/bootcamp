<?php
//Semana 1 Dia 4
$edad = 20;

echo "Edad de la persona: " . $edad . "<br>";

if ($edad >= 18) {
   echo "Eres mayor de edad. Puedes entrar al campo de batalla.<br>";
}
else {
   echo "Eres menor de edad. Aún no puedes entrar.<br>";
}

$arma = "espada";
switch ($arma) {
   case "espada":
      echo "tu arma es una espada. " . "<br>";
      break;
   case "arco":
      echo "tu arma es el arco. " . "<br>";
      break;
   default:
   echo "no tienes arma asignada." . "<br>" . "<br>";
}
?>

<?php
//Semana 1 Dia 4 RETO
echo "RETO: Crea un sistema que diga si un soldado aprueba (≥70) o reprueba (<70) una misión, usando un if." . "<br>";

$calificacion = 75;
echo "la calificacion del soldado es: " . $calificacion . "<br>";
if ($calificacion >= 70) {
   echo "Felicidades soldado eres aprobaste el examen." . "<br>" . "<br>";
}
else {
   echo "Reprobaste tu examen soldado, muy mal." . "<br>" . "<br>";
}
?>