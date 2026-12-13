<?php
require_once 'outils.php';
$pdo = connexionBdd();
$requete = $pdo->query('
    SELECT joueur.pseudo, partie.score
    FROM partie
    JOIN joueur ON partie.joueur_id = joueur.id
    ORDER BY partie.score DESC
    LIMIT 5
');
$topScores = $requete->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Concours de questions</title>
</head>
<body>
    <h1>Bienvenue au Concours de questions</h1>

    <p>
        <a href="hasard.php">Une question au hasard</a>
    </p>
    <h2>Top 5 des scores</h2>

    <table border="1">
        <thead>
            <tr>
                <th>Pseudo</th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topScores as $score): ?>
                <tr>
                    <td><?= htmlspecialchars($score['pseudo']) ?></td>
                    <td><?= htmlspecialchars($score['score']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>    
</body>
</html>
