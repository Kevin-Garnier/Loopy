<?php
//Affiche les resultas de la recherche
require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\data_Treatment.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\view.php");
phpHead();
$data = $_GET;
preTreatment($data);
$search = $data["q"];
searchPage($search);