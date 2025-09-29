<form method="post">
    Ingrese un número entero mayor o igual a 0: <input type="number" name="numero" min="0">
    <input type="submit" value="Enviar">
</form>

<?php
if (isset($_POST["numero"])) {
    $n = $_POST["numero"];

    if (is_numeric($n) && $n >= 0 && intval($n) == $n) {
        $n = intval($n);

        // Convertir el número a cadena
        $texto = strval($n);
        // Invertir la cadena
        $reversa = strrev($texto);

        // Verificar si es capicúa
        if ($texto == $reversa) {
            echo "SI, el ". $texto . " Si es un numero capicúa.";
        } else {
            echo "NO, el ". $texto . " No es un numero capicúa.";
        }
    } else {
        echo "Por favor, ingrese un número entero mayor o igual a 0.";
    }
}
?>

