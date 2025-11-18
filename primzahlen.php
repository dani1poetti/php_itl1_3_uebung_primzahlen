<!--/*-->
<!--* Project: 3. Uebung - Primzahlen -->
<!--* Klasse: 3aAPC / 2025-->
<!--* Author:  Daniel Pöttler-->
<!--* Last Change: 18.11.2025-->
<!--*    by:   ptr-->
<!--*    date: 18.11.2025-->
<!--* Copyright (c): LBS Eibiswald, 2025-->
<!--*/-->

<?php
// Prüfen, ob Werte übergeben sind
if (isset($_REQUEST["prim_zahl"])) {
    $prim_zahl = (float) $_REQUEST["prim_zahl"];
    $out = calc_prim($prim_zahl);
} else {
    $out = "";

}

// In dieser Funktion werden die Zahlen von 2 bis zur höchstmöglichen Zahl der Funktion is_prim übergeben
function calc_prim($prim_zahl) {
    $out = "";
    for ($i = 2; $i <= $prim_zahl; $i++) {
        $prim = is_prim($i, $prim_zahl);
        if ($prim) {
            $out .= $i . "<br>";
        }
    }
    return $out;
}

// Prüft, ob die Zahl eine Primzahl ist. Module rechnen, wenn rest == 0 dann keine Primzahl und ausstieg
function is_prim($i, $prim_zahl) {
    for ($div = 2; $div <= $i/2; $div++) {
        $rest = $i % $div;
        if ($rest == 0) {
            return false;
        }
    }
    return true;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Primzahlen</title>
</head>
<body>

<h1>Primzahlen | Pöttler</h1>

<form action="/itl1/3_uebung_primzahlen/primzahlen.php">

    Primzahl bis welcher Zahl ausgeben?<br>
    <input type="number" name="prim_zahl"><br><br>

    <input type="submit" value="Berechnen">

</form>
<!--Ausgabe des Outputs-->
<p><?=$out?></p>
</body>
</html>
