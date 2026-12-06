
<?php
// Déclaration d'un tableau associatif (Cours PHP, slide 64)
$etudiantsNote = array(
    "JOHN" => 9,
    "BOB" => 15.5,
    "RAYANE" => 7,
    "ROSIE" => 13
);

// Déclaration d'une fonction (Cours PHP, slide 71)
function estAdmissible($note) {
    // Condition if/else (Cours PHP, slide 67)
    if ($note >= 10) {
        return true;
    } else {
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 1 - Etudiants et Notes</title>
</head>
<body>

    <h2>Etudiants - Notes</h2>

    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>

        <?php
        // Parcours du tableau avec foreach (Cours PHP, slide 69)
        foreach ($etudiantsNote as $etud => $note) {

            // Vérification de l'admissibilité (Cours PHP, slide 67)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
        ?>

        <tr class="row" style="background-color: <?php echo $couleur; ?>;">
            <td class="etud"><?php echo $etud; ?></td>
            <td class="note"><?php echo $note; ?></td>
        </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>
