<?php
require_once 'outils.php';
$pdo = connexionBdd();
$idQuestion = $_POST['id_question'] ?? null;
$reponseUser = $_POST['reponse'] ?? null;

if ($idQuestion == null || $reponseUser == null) {
    die('Reponse invalide.');
}
$requete = $pdo->prepare('
SELECT * FROM question WHERE id = :id
');
$requete->execute([
    'id' => $idQuestion
]);
$question = $requete->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
    <h1>Résultat de votre réponse</h1>
    <p>
        <a href="index.php">Accueil</a>
    </p>
    <?php if ($question): ?>
        <p>Question : <?= htmlspecialchars($question['texte']) ?></p>
        <p>Votre réponse : <?= htmlspecialchars($reponseUser) ?></p>
        <?php if (strcasecmp($reponseUser, $question['reponse_correcte']) === 0): ?>
            <p>Felicitations, votre réponse est correcte !</p>
        <?php else: ?>
            <p>Erreur 101 : Votre réponse est incorrecte.</p>
        <?php endif; ?>
    <?php else: ?>
        <p>Question introuvable.</p>
    <?php endif; ?>
</body>
</html>

