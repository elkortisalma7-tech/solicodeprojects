
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header>
        <h1><?= $nom ?></h1>
        <p><?= $formation ?></p>
    </header>

    <!-- NAVIGATION -->
    <nav>
        <a href="#accueil">Accueil</a>
        <a href="#blog">Mon blog</a>
        <a href="#competences">Compétences</a>
        <a href="#projets">Projets</a>
        <a href="#contact">Contact</a>
    </nav>

    <main>

        <!-- ACCUEIL -->
        <section id="accueil">
            <h2>Bienvenue sur mon portfolio.</h2>
            <p>Je suis apprenante en développement web.</p>
        </section>

        <!-- BLOG -->
        <section id="blog">
            <h2>Mon blog</h2>
            <img src="blog.png" alt="Mon blog">
            <p>Développeuse et apprenante en développement web.</p>
        </section>

        <!-- COMPETENCES -->
        <section id="competences">
            <h2>Mes compétences.</h2>
    <?php if($competences >0): ?>
<?php foreach($competences as $competence): ?>
<h3> <?= $competence["nom"] ?></h3>
<p> <?= $competence["description"] ?></p>
<?php  endforeach ;?>
<?php  else :?>
                <p>Aucune compétence disponible.</p>
<?php endif ?>


        </section>

        <!-- PROJETS -->
        
<section id="projets">
    <h2>Mes projets.</h2>

    <?php if (count($projets) > 0): ?>

        <?php foreach ($projets as $projet): ?>

            <div class="projet">

                <h3><?= htmlspecialchars($projet["titre"]) ?></h3>

                <p>ID : <?= $projet["id"] ?></p>

                <p><?= htmlspecialchars($projet["description"]) ?></p>

                <img
                    src="<?= htmlspecialchars($projet["image"]) ?>"
                    alt="<?= htmlspecialchars($projet["titre"]) ?>"
                    width="200"
                >

                <p>
                    <a href="<?= htmlspecialchars($projet["lien"]) ?>">
                        Voir le projet
                    </a>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Aucun projet disponible.</p>

    <?php endif; ?>

</section>


    <!-- FOOTER -->
    <footer id="contact">
        <h2>Contact</h2>
        <p><strong>Contactez-moi</strong></p>
        <p>@ Salma El Korti</p>
    </footer>

</body>
</html>

