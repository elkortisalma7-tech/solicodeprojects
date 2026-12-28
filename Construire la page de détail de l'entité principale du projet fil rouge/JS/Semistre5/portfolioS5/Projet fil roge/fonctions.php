<?php
function get_produits() {

    $fichier = __DIR__ . "/data/projet.json";
    $contenu = file_get_contents($fichier);

    $donnees = json_decode($contenu, true);

    return $donnees;
}

?>
