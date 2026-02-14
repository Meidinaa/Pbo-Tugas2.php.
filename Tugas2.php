<?php
class KalkulatorSuhu {

    public function celsiusToFahrenheit($c) {
        return ($c * 9/5) + 32;
    }

    public function celsiusToKelvin($c) {
        return $c + 273.15;
    }

    public function fahrenheitToCelsius($f) {
        return ($f - 32) * 5/9;
    }

    public function kelvinToCelsius($k) {
        return $k - 273.15;
    }
}

$kalkulator = new KalkulatorSuhu();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Suhu</title>
</head>
<body>
    <h2>Kalkulator Konversi Suhu</h2>

    <form method="post">
        <input type="number" name="nilai" step="any" required>
        <select name="jenis">
            <option value="cf">Celsius ke Fahrenheit</option>
            <option value="ck">Celsius ke Kelvin</option>
            <option value="fc">Fahrenheit ke Celsius</option>
            <option value="kc">Kelvin ke Celsius</option>
        </select>
        <button type="submit">Hitung</button>
    </form>

    <?php
    if(isset($_POST['nilai'])) {
        $nilai = $_POST['nilai'];
        $jenis = $_POST['jenis'];

        switch($jenis) {
            case "cf":
                echo "Hasil: " . $kalkulator->celsiusToFahrenheit($nilai);
                break;
            case "ck":
                echo "Hasil: " . $kalkulator->celsiusToKelvin($nilai);
                break;
            case "fc":
                echo "Hasil: " . $kalkulator->fahrenheitToCelsius($nilai);
                break;
            case "kc":
                echo "Hasil: " . $kalkulator->kelvinToCelsius($nilai);
                break;
        }
    }
    ?>
</body>
</html>
