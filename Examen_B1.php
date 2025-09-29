<form method="post">
    Ingrese kWh consumidos: <input type="number" name="kwh" min="0">
    <input type="submit" value="Enviar">
</form>
<?php?>
<?php
if (isset($_POST["kwh"])) {
    $kwh = $_POST["kwh"];

    if (is_numeric($kwh) && $kwh >= 0 && intval($kwh) == $kwh) {
        if ($kwh <= 150) {
            $tarifa = 0.80;
        } elseif ($kwh <= 300) {
            $tarifa = 1.00;
        } else {
            $tarifa = 1.20;
        }

        $costo = $kwh * $tarifa;

        echo "Consumo: " . $kwh . " kWh<br>";
        echo "Tarifa aplicada: $" . number_format($tarifa, 2) . " por kWh<br>";
        echo "Costo total: $" . number_format($costo, 2) . "<br>";
    } else {
        echo "Por favor, ingrese un número entero, si es negativo no se lo va a permitir<br>";
    }
}
?>