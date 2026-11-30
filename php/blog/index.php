<?php
$posts = [
    [
        'title' => 'Bienvenue sur le blog',
        'excerpt' => 'Votre blog SimplySite est prêt à être personnalisé.',
    ],
];
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog | SimplySite</title>
  </head>
  <body>
    <main>
      <h1>Blog</h1>
      <?php foreach ($posts as $post): ?>
        <article>
          <h2><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8') ?></p>
        </article>
      <?php endforeach; ?>
    </main>
  </body>
</html>
