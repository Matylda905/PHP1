<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>BMI Kalkulator 3000</h1>

    <form method="post">
        <label for="weight">Zadej váhu (kg):</label>
        <input type="number" id="weight" name="weight" required><br><br>

        <label for="height">Zadej velikost (cm):</label>
        <input type="number" id="height" name="height" required><br><br>

        <input type="submit" value="Vypočítat BMI">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!empty($_POST["weight"]) && !empty($_POST["height"])) {
            $weight = $_POST["weight"];
            $height = $_POST["height"]/100;

            if ($height > 0) {
                $bmi = $weight / ($height * $height);
                echo "<h2>Tvůj BMI je: " . round($bmi, 2) . "</h2>";
            }
            
            if ($bmi < 18.5) {
                echo "<p>Máš podváhu.</p>";
            } elseif ($bmi >= 18.5 && $bmi < 25) {
                echo "<p>Máš normální váhu.</p>";
            } elseif ($bmi >= 25 && $bmi < 30) {
                echo "<p>Máš nadváhu.</p>";
            } else {
                echo "<p>Máš obezitu.</p>";
            }
        }
    }
    ?>
</body>
</html>