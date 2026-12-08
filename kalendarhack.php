<?php
    // Získání aktuálního měsíce z parametru URL (pokud je zadán), jinak použij aktuální měsíc
    $mesic = isset($_GET['mesic']) ? (int)$_GET['mesic'] : date('m');
    
    // Rok je pevně nastaven na aktuální rok
    $rok = date('Y');

    // Vytvoření časové značky pro první den vybraného měsíce
    $prvniDenMesice = mktime(0, 0, 0, $mesic, 1, $rok);

    // Zjištění počtu dní v měsíci
    $pocetDniVMesici = date('t', $prvniDenMesice);

    // Získání názvu měsíce (v angličtině)
    $jmenoMesice = date('F', $prvniDenMesice);

    // Zjištění dne v týdnu, kdy měsíc začíná (1 = Pondělí, 7 = Neděle)
    $zacatekDne = date('N', $prvniDenMesice);

    // Pole obsahující názvy dnů v týdnu v češtině
    $dnyVTydnu = ['Po', 'Út', 'St', 'Čt', 'Pá', 'So', 'Ne'];

    // Zobrazení nadpisu kalendáře
    echo "<h1>KALENDÁŘ</h1>";
    echo "<h2>$jmenoMesice $rok</h2>";

    // Formulář pro výběr měsíce
    echo '<form method="GET">';
    echo '<label for="mesic">Měsíc:</label>';
    echo '<select id="mesic" name="mesic">';
    for ($m = 1; $m <= 12; $m++) {
        // Pokud je aktuální měsíc vybraný, označ ho jako "selected"
        $vybrano = ($m == $mesic) ? 'selected' : '';
        echo "<option value='$m' $vybrano>" . date('F', mktime(0, 0, 0, $m, 1)) . "</option>";
    }
    echo '</select>';
    echo '<button type="submit">Zobrazit</button>';
    echo '</form>';

    // Začátek tabulky kalendáře
    echo '<table border="1" style="width: 100%; text-align: center; border-collapse: collapse;">';
    echo '<tr>';
    foreach ($dnyVTydnu as $den) {
        // Zobrazení názvů dnů v týdnu jako hlavičky tabulky
        echo "<th>$den</th>";
    }
    echo '</tr><tr>';

    // Přidání prázdných buněk před prvním dnem měsíce
    for ($i = 1; $i < $zacatekDne; $i++) {
        echo '<td></td>';
    }

    // Generování buněk pro každý den v měsíci
    for ($den = 1; $den <= $pocetDniVMesici; $den++) {
        echo "<td>$den</td>";
        // Pokud je den neděle (7. den v týdnu), ukonči řádek a začni nový
        if (($den + $zacatekDne - 1) % 7 == 0) {
            echo '</tr><tr>';
        }
    }

    // Přidání prázdných buněk po posledním dni měsíce
    while (($den + $zacatekDne - 1) % 7 != 0) {
        echo '<td></td>';
        $den++;
    }

    echo '</tr>';
    echo '</table>';
?>