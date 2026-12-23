

<?php
function get_donnees($fishier){
    if(!file_exists($fishier)){
        return [];
    }

    $contenu =file_get_contents($fishier);
    $donnees =json_decode($contenu,true);

    return is_array($donnees)?$donnees:[];
}
 function get_portfolio(){
    $fishier =__DIR__."/data/portfolio.json";
    return get_donnees($fishier);
 }
 function get_competences(){
    $fishier =__DIR__."/data/competences.json";
    return get_donnees($fishier);
 }
 function get_projets(){
    $fishier =__DIR__."/data/projet.json";
    return get_donnees($fishier);
 }
?>