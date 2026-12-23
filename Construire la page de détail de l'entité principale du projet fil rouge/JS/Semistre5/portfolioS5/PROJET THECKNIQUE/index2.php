 <?php  
 require_once "fonctions.php";
 $portfolio = get_portfolio();

 $competences = get_competences();
 
 $projets =get_projets();

require "index-template.php";

 ?> 