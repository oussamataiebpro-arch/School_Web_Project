<?php
$pseudo = trim($_GET["pseudo"] ?? "");
$email = trim($_GET["email"] ?? "");
$categorie = trim($_GET["categorie"] ?? "");
$newsletter = trim($_GET["newsletter"] ?? "");
$frequence = trim($_GET["frequence"] ?? "");


$pages = [
    "python" => ["label" => "page Python", "url" => "python.html"],
    "web" => ["label" => "page HTML / CSS / JavaScript", "url" => "web.html"],
    "java" => ["label" => "page Java / JavaFX / C", "url" => "java.html"],
    "quiz" => ["label" => "page Quiz", "url" => "quiz.html"]
];

$suggestion = $pages[$categorie] ?? ["label" => "page d’accueil", "url" => "index.html"];
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ProgWeb - Résultat contact</title>
    <link rel="stylesheet" href="Style.css" />
  </head>
  <body>
    <header class="site-header">
      <h1>Résultat du formulaire</h1>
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
        <h2>Données reçues</h2>
        <p>
          J’ai créé cette page pour vérifier que les informations envoyées par
          le formulaire en méthode GET sont bien récupérées et affichées avec PHP.
        </p>
        <p><strong>Pseudo :</strong> <?= htmlspecialchars($pseudo) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($email) ?></p>
        <p><strong>Catégorie :</strong> <?= htmlspecialchars($categorie) ?></p>
        <p><strong>Newsletter :</strong> <?= htmlspecialchars($newsletter) ?></p>
        <p>
          <strong>Fréquence :</strong>
          <?= htmlspecialchars($frequence !== "" ? $frequence : "non renseignée") ?>
        </p>
        <p>
          Proposition :
          <a href="<?= htmlspecialchars($suggestion["url"]) ?>">
            Consulter la <?= htmlspecialchars($suggestion["label"]) ?>
          </a>
        </p>
      </section>
    </main>

    <footer class="site-footer">
      <p>Projet web HTML / CSS / JavaScript / PHP - ESIEE IT 2026</p>
      <a href="contact.html">Retour au formulaire de contact</a>
    </footer>
  </body>
</html>











