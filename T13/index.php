<?php
// 1 charger le module defonctions 
require_once 'fonctions.php';
//2 préparer les données pour la vue 
$articles = get_derniers_articles();
$categories = get_categories();
//3 charger le template d'affichage 
require 'index-template.php';