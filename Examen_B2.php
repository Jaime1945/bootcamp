<form method="post">
    Ingrese un número entero mayor o igual a 1: <input type="number" name="N" min="1">
    <input type="submit" value="Enviar">
</form>

<?php
if (isset($_POST["N"])) {
    $N = $_POST["N"];

    if (is_numeric($N) && $N >= 1 && intval($N) == $N) {
        $N = intval($N);
        $suma = 0;

        echo "Lista del 1 al $N:<br>";

        for ($i = 1; $i <= $N; $i++) {
            if ($i % 3 == 0 || $i % 5 == 0) {
                echo $i . "* ";
                $suma += $i;
            } else {
                echo $i . " ";
            }
        }

        echo "<br>Suma de múltiplos: $suma<br>";
    } else {
        echo "Coloque un número mayor o igual a 1.<br>";
    }
}
?>

