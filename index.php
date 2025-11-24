<?php
// PAL Werte (wie aktiv die Person ist)
$palWerte = [
    'sitting_low'  => 1.2, 
    'office'       => 1.45, 
    'mixed'        => 1.65,
    'standing'     => 1.85,
    'heavy'        => 2.2,
];

// Namen für die PAL Werte
$palNamen = [
    'sitting_low' => 'Sitzend (kaum Bewegung)',
    'office'      => 'Büroarbeit',
    'mixed'       => 'Gemischte Tätigkeit',
    'standing'    => 'Viel Stehen / Gehen',
    'heavy'       => 'Körperlich schwere Arbeit',
];

$ergebnis = null;

// Wenn der Benutzer auf "Berechnen" geklickt hat
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Daten aus dem Formular holen
    $geschlecht = $_POST['sex'];
    $alter = (float) $_POST['age'];
    $gewicht = (float) $_POST['weight'];
    $groesse = (float) $_POST['height'];

    // Grundumsatz berechnen (Kalorienverbrauch in Ruhe)
    if ($geschlecht === 'female') {
        $grundumsatz = 655.1 + 9.6 * $gewicht + 1.8 * $groesse - 4.7 * $alter;
    } else {
        $grundumsatz = 66.47 + 13.7 * $gewicht + 5 * $groesse - 6.8 * $alter;
    }

    // PAL berechnen (wie aktiv man am Tag war)
    $gesamtStunden = 0; 
    $palSumme = 0;

    // Schlaf hinzufügen (8 Stunden)
    $schlafStunden = 8;
    $gesamtStunden += $schlafStunden;
    $palSumme += $schlafStunden * 0.95;

    // Aktivitäten durchgehen
    foreach ($palWerte as $key => $wert) {
        // Stunden für diese Aktivität holen
        $stunden = (float) ($_POST['hours'][$key] ?? 0);
        
        $gesamtStunden += $stunden;
        $palSumme += $stunden * $wert;
    }

    // Wenn noch Stunden fehlen, als Schlaf zählen
    if ($gesamtStunden < 24) {
        $fehlendeStunden = 24 - $gesamtStunden;
        $palSumme += $fehlendeStunden * 0.95;
    }

    // Durchschnittlichen PAL berechnen
    $durchschnittPAL = $palSumme / 24;

    // Täglichen Kalorienbedarf berechnen
    $tagesBedarf = $grundumsatz * $durchschnittPAL;

    // Ergebnisse speichern
    $ergebnis = [
        'grundumsatz' => round($grundumsatz),
        'pal'         => round($durchschnittPAL, 2),
        'tagesbedarf' => round($tagesBedarf),
        'abnehmen'    => round($tagesBedarf - 400),
        'zunehmen'    => round($tagesBedarf + 400)
    ];
}
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <title>Kalorienrechner</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Kalorienrechner</h2>
        <form method="post">
            <label>Geschlecht:</label><br>
            <select name="sex" required>
                <option value="male">Mann</option>
                <option value="female">Frau</option>
            </select><br><br>

            <label>Alter:</label><br>
            <input type="number" name="age" required><br><br>

            <label>Gewicht (kg):</label><br>
            <input type="number" name="weight" step="0.1" required><br><br>

            <label>Größe (cm):</label><br>
            <input type="number" name="height" required><br><br>

            <h3>Aktivitäten - Stunden pro Tag eingeben</h3>
            <p>Schlaf (8 Stunden) wird automatisch berechnet</p>
            
            <table>
                <tr>
                    <th>Aktivität</th>
                    <th>PAL Wert</th>
                    <th>Stunden</th>
                </tr>

                <?php foreach ($palWerte as $key => $wert): ?>
                    <tr>
                        <td><?= $palNamen[$key]; ?></td>
                        <td><?= $wert ?></td>
                        <td>
                            <input type="number" 
                                   name="hours[<?= $key ?>]" 
                                   min="0" max="24" step="0.5">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <br>
            <button type="submit">Berechnen</button>
        </form>

        <?php if ($ergebnis): ?>
            <hr>
            <h3>Ergebnis</h3>
            <p><strong>Grundumsatz:</strong> <?= $ergebnis['grundumsatz'] ?> kcal</p>
            <p><strong>Durchschnittlicher PAL:</strong> <?= $ergebnis['pal'] ?></p>
            <p><strong>Täglicher Kalorienbedarf:</strong> <?= $ergebnis['tagesbedarf'] ?> kcal</p>
            <p><strong>Zum Abnehmen:</strong> <?= $ergebnis['abnehmen'] ?> kcal</p>
            <p><strong>Zum Zunehmen:</strong> <?= $ergebnis['zunehmen'] ?> kcal</p>
        <?php endif; ?>
    </div>
</body>

</html>
