<?php
// Force le chargement absolu du routeur
require_once dirname(__FILE__) . '/Controlleur/Routeur.php';

$routeur = new Routeur();
$routeur->routerRequete();
