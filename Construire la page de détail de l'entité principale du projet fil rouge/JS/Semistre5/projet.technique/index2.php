<?php

require_once "fonctions.php";

$nom = "Salma el korti.";
$formation = "Apprenante en developpement web.";

$competences = [
    [
        "nom" => "HTML </> ",
        "description" => "Structure des pages web"
    ],
    [
        "nom" => "CSS ",
        "description" => "Mise en forme des pages web"
    ],
    [
        "nom" => "PHP </> ",
        "description" => "Créer des pages web dynamiques"
    ],
    [
        "nom" => "Javascript",
        "description" => "Création d'interactions "
    ]
];

$projets = get_projets();

require_once "index-template.php";

