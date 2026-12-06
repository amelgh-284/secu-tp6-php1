
<?php
// Déclaration d'un tableau associatif (Cours PHP, slide 64)
$serveurs = array(
    "api-01" => array("cpu" => 45, "ram" => 60, "status" => "1"),
    "api-02" => array("cpu" => 92, "ram" => 78, "status" => "1"),
    "db-prod" => array("cpu" => 70, "ram" => 95, "status" => "1"),
    "web-01" => array("cpu" => 30, "ram" => 40, "status" => "1"),
    "web-02" => array("cpu" => 55, "ram" => 65, "status" => "0"),
    "cache-01" => array("cpu" => 88, "ram" => 92, "status" => "1")
);

// Initialisation des variables (Cours PHP, slide 60)
$total_online_servers = 0;
$somme_scores = 0;
$best_score = -1;
$best_serv = "";

// Parcours du tableau avec foreach (Cours PHP, slide 69)
foreach ($serveurs as $nom => $infos) {

    // Calcul du score avec les opérateurs arithmétiques (slide 66)
    $score = 100 - ($infos["cpu"] + $infos["ram"]) / 2;

    // Comptage des serveurs en ligne (Cours PHP, slide 67)
    if ($infos["status"] == "1") {
        $total_online_servers++;
    }

    // Calcul de la somme des scores
    $somme_scores += $score;

    // Recherche du meilleur serveur (Cours PHP, slide 67)
    if ($score > $best_score) {
        $best_score = $score;
        $best_serv = $nom;
    }
}

// Calcul de la moyenne des scores
$moy_scores = $somme_scores / count($serveurs);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 2 - Monitoring de serveurs</title>
</head>
<body>

    <h2>Monitoring de serveurs</h2>

    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>

        <?php
        // Parcours du tableau pour afficher les serveurs (slide 69)
        foreach ($serveurs as $nom => $infos) {

            // Calcul du score (Cours PHP, slide 66)
            $score = 100 - ($infos["cpu"] + $infos["ram"]) / 2;

            // Détermination du status et de l'état (Cours PHP, slide 67)
            if ($infos["status"] == "0") {
                $status = "offline";
            } else {
                $status = "online";
            }

            // Détermination de l'état critique (slide 67)
            if ($infos["cpu"] > 85 || $infos["ram"] > 90) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            // Détermination de la couleur de la ligne
            if ($status == "offline") {
                $couleur = "rgb(200,200,200)";
            } elseif ($etat == "CRITIQUE") {
                $couleur = "rgb(255,180,180)";
            } elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)";
            } else {
                $couleur = "rgb(255,220,150)";
            }
        ?>

        <tr class="row" style="background-color: <?php echo $couleur; ?>;">
            <td class="serveur"><?php echo $nom; ?></td>
            <td class="cpu"><?php echo $infos["cpu"]; ?></td>
            <td class="ram"><?php echo $infos["ram"]; ?></td>
            <td class="status"><?php echo $status; ?></td>
            <td class="score"><?php echo $score; ?></td>
            <td class="etat"><?php echo $etat; ?></td>
        </tr>

        <?php
        }
        ?>

    </table>

    <h3>Résumé</h3>

    <p>
        Serveurs online:
        <span id="total_online_servers">
            <?php echo $total_online_servers; ?>
        </span>
    </p>

    <p>
        Score moyen:
        <span id="moy_scores">
            <?php echo $moy_scores; ?>
        </span>
    </p>

    <p>
        Meilleur serveur:
        <span id="best_serv">
            <?php echo $best_serv . " (" . $best_score . ")"; ?>
        </span>
    </p>

</body>
</html>
