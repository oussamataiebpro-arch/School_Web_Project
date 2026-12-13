<?php
require_once 'outils.php';
$pdo = connexionBdd();
$requete = $pdo->query('SELECT *, RAND() AS hasard FROM question ORDER BY hasard LIMIT 1'
);
$question = $requete->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Question au hasard</title>
</head>
<body>
    <h1>Question au hasard</h1>

    <p>
        <a href="index.php">Accueil</a>
    </p>
    <?php if ($question): ?>
        <form method="post" action="hasard-resultat.php"> 
            <p><?= htmlspecialchars($question['texte']) ?></p>
            <input type="hidden" name="id_question" value="<?= htmlspecialchars($question['id']) ?>">
            <button type="submit" name="reponse" value="Oui">Oui</button>
            <button type="submit" name="reponse" value="Non">Non</button>
            
        </form>
    <?php else: ?>
        <p>Aucune question disponible.</p>
    <?php endif; ?>


</body>
</html>