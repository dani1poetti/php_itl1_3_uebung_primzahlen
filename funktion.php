<!--/*-->
<!--* Project: 3. Uebung - Logarithmische Funktion -->
<!--* Klasse: 3aAPC / 2025-->
<!--* Author:  Daniel Pöttler-->
<!--* Last Change: 18.11.2025-->
<!--*    by:   ptr-->
<!--*    date: 18.11.2025-->
<!--* Copyright (c): LBS Eibiswald, 2025-->
<!--*/-->

<?php
// Prüfen, ob Werte übergeben sind
if (isset($_REQUEST["faktor"])) {
    $faktor = (float) $_REQUEST["faktor"];
    $zahl = (float) $_REQUEST["zahl"];
    $out = log_calc($zahl, $faktor);
} else {
    $out = "";
}

// Diese Funktion, berechnet in einer Schleife den Logarithmus und speichert den Output in einer Variable
function log_calc ($zahl, $faktor) {
    $out = "";
    for ($i = 1; $i <= $zahl; $i++) {
        $log = log($i) * $faktor;
        $sterne = round($log);
        $out .= str_repeat("*", $sterne) . "<br>";
    }
    // gesamter Output zurück geben
    return $out;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Logarithmische Funktion</title>
</head>
<body>

<h1>Logarithmische Funktion | Pöttler</h1>

<form action="/itl1/3_uebung_primzahlen/funktion.php">

    Bis welcher Zahl?<br>
    <input type="number" name="zahl"><br><br>

    Welcher Faktor?<br>
    <input type="number" name="faktor"><br><br>

    <input type="submit" value="Berechnen">

</form>
<!--Ausgabe des Outputs-->
<p><?=$out?></p>
</body>
</html>