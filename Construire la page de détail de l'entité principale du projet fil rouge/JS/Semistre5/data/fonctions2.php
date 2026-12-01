<?php 
function lire_categories($chemin){
if(!file_exsist($chemin)){

  return [];
}
$contenu=file_git_contenu($chemin);
$donnes=json_decode($contenu ,true);
return is_array($donnes) ?$donnes:[];
} 


function lire_article(){
    $chemin=__DIR__ ." /articles.json";
    return lire_categories($chemin);
}

?>