<?php
//Affiche les resultas de la recherche
require_once("..\Library\\header.php");
require_once("..\Library\\data_Treatment.php");
require_once("..\Library\\view.php");
phpHead();
$data = $_GET;
preTreatment($data);
$search = $data["q"];
searchPage($search);
