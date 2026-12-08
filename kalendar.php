<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="kalendar.css">
    <title>KALENDÁŘ</title>
</head>
<body>

<?php
    $mesic = isset($_GET['mesic']) ? (int)$_GET['mesic'] : date('m');
    $rok = date('Y');

    $prvniDenMesice = mktime(0, 0, 0, $mesic, 1, $rok);
    $pocetDniVMesici = date('t', $prvniDenMesice);
    $jmenoMesice = date('F', $prvniDenMesice);
    $zacatekDne = date('N', $prvniDenMesice);

    $dnyVTydnu = ['Po', 'Út', 'St', 'Čt', 'Pá', 'So', 'Ne'];

    echo "<h1>KALENDÁŘ</h1>";
    echo "<h2>$jmenoMesice $rok</h2>";

    echo '<form method="GET">';
    echo '<label for="mesic"><strong>Měsíc:</strong></label>';
    echo '<select id="mesic" name="mesic">';
    for ($m = 1; $m <= 12; $m++) {
        $vybrano = ($m == $mesic) ? 'selected' : '';
        echo "<option value='$m' $vybrano>" . date('F', mktime(0, 0, 0, $m, 1)) . "</option>";
    }
    echo '</select>';
    echo '<button type="submit">Zobrazit</button>';
    echo '</form>';

    echo '<table border="1" style="width: 100%; text-align: center; border-collapse: collapse;">';
    echo '<tr>';
    foreach ($dnyVTydnu as $den) {
        echo "<th>$den</th>";
    }
    echo '</tr><tr>';

    for ($i = 1; $i < $zacatekDne; $i++) {
        echo '<td></td>';
    }

    for ($den = 1; $den <= $pocetDniVMesici; $den++) {
        echo "<td>$den</td>";
        if (($den + $zacatekDne - 1) % 7 == 0) {
            echo '</tr><tr>';
        }
    }

    while (($den + $zacatekDne - 1) % 7 != 0) {
        echo '<td></td>';
        $den++;
    }

    echo '</tr>';
    echo '</table>';
?>
</body>
</html>