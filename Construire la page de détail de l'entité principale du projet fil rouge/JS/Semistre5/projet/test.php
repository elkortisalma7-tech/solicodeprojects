<?php  
require_once 'functions.php';
$articles=get_derniers_articles();
$categories=get_categories();

echo "Article trouvés: " . count($articles) . "\n";
echo "Categorie trouvés :" .count($categories) . "\n";
?>