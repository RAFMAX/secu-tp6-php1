<?php
// TP6 PHP - Exercice 2 : Monitoring de serveurs

// Tableau associatif de tableaux associatifs (cours ch6, slide 64)
// Clé = nom du serveur ; "status" vaut "1" (online) ou "0" (offline)
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"],
];

// Score d'un serveur : 100 - (cpu + ram) / 2 (fonction, slide 71 ; opérateurs, slide 66)
function calculerScore($cpu, $ram)
{
    return 100 - ($cpu + $ram) / 2;
}

// Critique si cpu > 85 OU ram > 90 (opérateur logique ||, slide 66)
function estCritique($cpu, $ram)
{
    return $cpu > 85 || $ram > 90;
}

// Variables pour le résumé (slide 60)
$total_online_servers = 0;
$somme_scores = 0;
$best_serv = "";
$best_score = -1;
$lignes = "";

// Boucle foreach (slide 69) : une ligne du tableau par serveur
foreach ($serveurs as $serveur => $infos) {
    $cpu = $infos["cpu"];
    $ram = $infos["ram"];
    $online = $infos["status"] === "1";
    $status = $online ? "online" : "offline";
    $score = calculerScore($cpu, $ram);

    // Etat affiché (conditions, slide 67)
    if (estCritique($cpu, $ram)) {
        $etat = "CRITIQUE";
    } elseif ($score >= 50) {
        $etat = "OK";
    } else {
        $etat = "ATTENTION";
    }

    // Couleur de la ligne : offline est prioritaire sur les autres états
    if (!$online) {
        $couleur = "rgb(200,200,200)"; // gris
    } elseif ($etat === "CRITIQUE") {
        $couleur = "rgb(255,180,180)"; // rouge
    } elseif ($etat === "OK") {
        $couleur = "rgb(180,255,180)"; // vert
    } else {
        $couleur = "rgb(255,220,150)"; // orange
    }

    // Mise à jour du résumé
    if ($online) {
        $total_online_servers++;
    }
    $somme_scores += $score;
    if ($score > $best_score) {
        $best_score = $score;
        $best_serv = $serveur;
    }

    // Concaténation avec .= (slide 61) ; CSS inline
    $lignes .= "<tr class=\"row\" style=\"background-color: $couleur;\">"
        . "<td class=\"serveur\">$serveur</td>"
        . "<td class=\"cpu\">$cpu</td>"
        . "<td class=\"ram\">$ram</td>"
        . "<td class=\"status\">$status</td>"
        . "<td class=\"score\">$score</td>"
        . "<td class=\"etat\">$etat</td>"
        . "</tr>\n";
}

// Score moyen de tous les serveurs ; count() : fonction native sur les tableaux (slide 65)
$moy_scores = $somme_scores / count($serveurs);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <!-- Affichage court des variables PHP (slide 61) -->
        <?= $lignes ?>
    </table>

    <h3>Résumé</h3>
    <p id="total_online_servers">Serveurs online: <?= $total_online_servers ?></p>
    <p id="moy_scores">Score moyen: <?= $moy_scores ?></p>
    <p id="best_serv">Meilleur serveur: <?= $best_serv ?> (<?= $best_score ?>)</p>
</body>
</html>
