<?php
$reponse = filter_input(INPUT_POST, 'reponse', FILTER_VALIDATE_INT);
$solution = 4;
if ($reponse === null || $reponse === false) {
    $message = "La réponse envoyée n’est pas un nombre valide.";
} elseif ($reponse < $solution) {
    $message = "La réponse est trop petite. Il faut compter tous les langages utilisés dans le projet.";
} elseif ($reponse > $solution) {
    $message = "La réponse est trop grande. Il faut compter uniquement HTML, CSS, JavaScript et PHP.";
} else {
    $message = "Bonne réponse : le projet utilise principalement 4 langages.";
}

?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ProgWeb - Résultat devinette</title>
    <link rel="stylesheet" href="Style.css" />
  </head>
  <body>
    <header class="site-header">
      <h1>Résultat de la devinette</h1>
      <nav aria-label="Navigation principale">
        <a href="index.html">Accueil</a>
        <a href="python.html">Python</a>
        <a href="web.html">HTML / CSS / JS</a>
        <a href="java.html">Java / JavaFX</a>
        <a href="quiz.html">Quiz</a>
      </nav>
    </header>

    <main class="page-container">
      <section class="result-box">
        <h2>Commentaire</h2>
        <p>
          J’ai fait cette page pour tester un formulaire envoyé en POST et
          afficher un message différent selon la valeur numérique saisie.
        </p>
        <p><?= htmlspecialchars($message) ?></p>
        <a class="card-link" href="quiz.html">Retourner au quiz</a>
      </section>
    </main>

    <footer class="site-footer">
      <p>Projet web HTML / CSS / JavaScript / PHP - ESIEE IT 2026</p>
      <a href="contact.html">Accéder au formulaire de contact</a>
    </footer>
  </body>
</html>