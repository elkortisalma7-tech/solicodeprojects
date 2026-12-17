
<?php

function get_projets() {

    $fichier = __DIR__ . "/data/projet.json";

    if (file_exists($fichier)) {

        $contenu = file_get_contents($fichier);

        $projets = json_decode($contenu, true);

        return $projets ?? [];
    }

    return [];
}

