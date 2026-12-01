<?php
// 1. Charger le module de fonctions
require_once 'fonctions.php';

// 2. Préparer les données pour la vue
$articles = get_derniers_articles();
$categories = get_categories();

// 3. Charger le template
require 'index-template.php';