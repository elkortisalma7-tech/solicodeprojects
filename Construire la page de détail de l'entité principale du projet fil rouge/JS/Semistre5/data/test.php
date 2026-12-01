<?php

require_once __DIR__ . "/fonctions2.php";

$articles = lire_articles();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Articles</title>
</head>
<body>

<?php foreach ($articles as $art) : ?>

    <h1><?= htmlspecialchars($art["titre"]) ?></h1>

<?php endforeach; ?>

</body>
</html>