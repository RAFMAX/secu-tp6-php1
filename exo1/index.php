<?php
// TP6 PHP - Exercice 1 : Etudiants-Note

// Tableau associatif : clé = nom de l'étudiant, valeur = moyenne (cours ch6, slide 64)
$etudiantsNote = [
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13,
];

// Fonction qui retourne vrai si la note est supérieure ou égale à 10 (slide 71)
function estAdmissible($note)
{
    // Opérateur de comparaison >= (slide 66)
    return $note >= 10;
}

// Fonction qui parcourt les étudiants et affiche une ligne par étudiant (slide 71)
// Le tableau est reçu en paramètre car une variable globale n'est pas visible ici (slide 73)
function afficherEtudiants($etudiants)
{
    // Boucle foreach avec clé => valeur (slide 69)
    foreach ($etudiants as $nom => $note) {
        // Condition if / else (slide 67)
        if (estAdmissible($note)) {
            $couleur = "rgb(136,248,136)"; // vert
        } else {
            $couleur = "rgb(251,173,173)"; // rouge
        }

        // Affichage avec echo (slide 61) ; CSS inline sur la cellule de la note
        echo "<tr class=\"row\">";
        echo "<td class=\"etud\">$nom</td>";
        echo "<td class=\"note\" style=\"background-color: $couleur;\">$note</td>";
        echo "</tr>\n";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <!-- PHP mélangé avec du HTML (slide 58) -->
        <?php afficherEtudiants($etudiantsNote); ?>
    </table>
</body>
</html>
