<?php
date_default_timezone_set("Europe/Rome");

$logFile = "data/log.txt";

$scale = ["Celsius", "Fahrenheit", "Kelvin"];

$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ip_machine = $_SERVER["REMOTE_ADDR"];
    $port = $_SERVER["REMOTE_PORT"];
    $actual_time = date("Y-m-d H:i:s");

    $temperaturaInput = trim($_POST["temperatura"] ?? "");
    $da = $_POST["da"] ?? "";
    $a = $_POST["a"] ?? "";

    if ($temperaturaInput === "" || !is_numeric($temperaturaInput)) {
        $error = "Valore non valido. Inserisci un numero.";
        $log = "[ERROR] - [$actual_time] - $ip_machine - valore non valido: \"$temperaturaInput\"";
    } elseif (!in_array($da, $scale) || !in_array($a, $scale)) {
        $error = "Scale di conversione non valide.";
        $log = "[ERROR] - [$actual_time] - $ip_machine - scale non valide: $da → $a";
    } else {
        $valore = floatval($temperaturaInput);
        $valoreFinale = $valore;

        switch ($da) {
            case "Fahrenheit":
                $valoreC = ($valore - 32) * 5 / 9;
                break;
            case "Kelvin":
                $valoreC = $valore - 273.15;
                break;
            default:
                $valoreC = $valore;
        }

        switch ($a) {
            case "Fahrenheit":
                $valoreFinale = $valoreC * 9 / 5 + 32;
                break;
            case "Kelvin":
                $valoreFinale = $valoreC + 273.15;
                break;
            default:
                $valoreFinale = $valoreC;
        }

        $valoreFinale = round($valoreFinale, 2);

        $log = "[LOG] - [$actual_time] - $ip_machine - From $da to $a - {$valore}° - {$valoreFinale}°";

        $result = "$valore °$da = $valoreFinale °$a";
    }

    $handler = fopen($logFile, "a");
    fwrite($handler, "\n" . $log);
    fclose($handler);
}
?>


<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convertitore di Temperatura</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-6 bg-white p-4 rounded shadow">
        <h3 class="text-center mb-4">TemperatureConverter</h3>

        <form method="post" action="">
            <div class="form-group">
                <label for="temperatura">Temperatura:</label>
                <input type="text" name="temperatura" id="temperatura" class="form-control"
                       value="<?= htmlspecialchars($_POST['temperatura'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="da">Scala di partenza:</label>
                <select name="da" id="da" class="form-control">
                    <?php
                    foreach ($scale as $s) {
                        $selected = (isset($_POST['da']) && $_POST['da'] === $s) ? 'selected' : '';
                        echo "<option value='$s' $selected>$s</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="a">Scala di arrivo:</label>
                <select name="a" id="a" class="form-control">
                    <?php
                    foreach ($scale as $s) {
                        $selected = (isset($_POST['a']) && $_POST['a'] === $s) ? 'selected' : '';
                        echo "<option value='$s' $selected>$s</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary btn-block mt-3">Converti</button>
        </form>

        <?php if ($error): ?>
            <div class="alert alert-danger mt-4 text-center"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($result): ?>
            <div class="alert alert-success mt-4 text-center"><strong><?= htmlspecialchars($result) ?></strong></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
