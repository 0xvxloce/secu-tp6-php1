<!DOCTYPE html>
<html>
<head>
    <title>Exercice 2 - Monitoring de serveurs</title>
</head>
<body>
    <h1>Monitoring des serveurs</h1>

    <?php
    // Déclaration du tableau associatif des serveurs (Slide 64)
    $serveurs = array(
        'api-01' => array('cpu' => 45, 'ram' => 60, 'status' => '1'),
        'api-02' => array('cpu' => 92, 'ram' => 78, 'status' => '1'),
        'db-prod' => array('cpu' => 70, 'ram' => 95, 'status' => '1'),
        'web-01' => array('cpu' => 30, 'ram' => 40, 'status' => '1'),
        'web-02' => array('cpu' => 55, 'ram' => 65, 'status' => '0'),
        'cache-01' => array('cpu' => 88, 'ram' => 92, 'status' => '1')
    );

    // Fonction pour calculer le score (Slide 71)
    function calculerScore($cpu, $ram) {
        // Score = 100 - moyenne(cpu, ram)
        // On S'Assure que le score ne soit pas négatif
        $score = 100 - ($cpu + $ram) / 2;
        return max(0, $score); // Empêche les scores négatifs
    }

    // Fonction pour déterminer l'état (Slide 67) 
    function determinerEtat($cpu, $ram, $score) {
        // Cas 1: CRITIQUE si CPU > 85 OU RAM > 90
        if ($cpu > 85 || $ram > 90) {
            return 'CRITIQUE';
        }
        // Cas 2: ATTENTION si score < 50
        elseif ($score < 50 ) {
            return 'ATTENTION';
        }
        // Cas 3: OK pour tous les autres cas 
        else {
            return 'OK';
        }
    }

    // Fonction pour déterminer la couleur de fond (Slide 67)
    function getCouleurFond($status, $etat) {
        if ($status == '0') {
            return 'background-color: rgb(200,200,200);'; // Gris pour offline
        } elseif ($etat == 'CRITIQUE') {
            return 'background-color: rgb(255,180,180);'; // Rouge pour critique
        } elseif ($etat == 'OK') {
            return 'background-color: rgb(180,255,180);'; // Vert pour OK
        } else { // ATTENTION
            return 'background-color: rgb(255,220,150);'; // Orange pour attention
        }
    }

    // Calcul des statistiques globales
    $totalOnline = 0; //nombre de serveurs en ligne
    $totalScores = 0;
    $meilleurScore = -1;
    $meilleurServeur ='' ;
    $total = count($serveurs);


    foreach($serveurs as $nom => $infos) {
        if ($infos['status'] == '1') {
            $totalOnline++;
        }
        
        $score = calculerScore($infos['cpu'], $infos['ram']);
        $totalScores += $score;
        
        // Recherche du meilleur serveur (Slide 67 - conditions)
        if ($score > $meilleurScore) {
            $meilleurScore = $score;
            $meilleurServeur = $nom;
        }
    }

    // Calcul du score moyen 
    $scoreMoyen = ($total > 0) ? ($totalScores / $total) : 0;
    ?>

    <!-- Tableau des serveurs -->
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
        // Deuxième passe pour afficher les serveurs (Slide 69 - foreach)
        foreach($serveurs as $nom => $infos) {
            $cpu = $infos['cpu'];
            $ram = $infos['ram'];
            $status = $infos['status'];
            $statusTexte = ($status == '1') ? 'online' : 'offline';
            
            $score = calculerScore($cpu, $ram);
            
            // Déterminer l'état selon la logique du résultat attendu
            $etat = determinerEtat($cpu, $ram, $score);
            
            // Déterminer la couleur de fond
            $couleurFond = getCouleurFond($status, $etat);
            
            echo "<tr class='row' style='$couleurFond'>";
            echo "<td class='serveur'>$nom</td>";
            echo "<td class='cpu'>$cpu</td>";
            echo "<td class='ram'>$ram</td>";
            echo "<td class='status'>$statusTexte</td>";
            echo "<td class='score'>" . number_format($score, 1) . "</td>";
            echo "<td class='etat'>$etat</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <!-- Résumé -->
    <h2>Résumé</h2>
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo number_format($scoreMoyen, 1); ?></span></p>
    <p>Meilleur serveur: <span id="best_serv">
        <?php 
        if ($meilleurServeur != '') {
            echo $meilleurServeur . " (" . number_format($meilleurScore, 1) . ")";
        } else {
            echo "Aucun serveur disponible ";
        }
    ?>
    </span></p>

</body>
</html>