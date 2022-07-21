<?php
//Affiche le nombre et les abonnements de l'utilisateur
require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\view.php");
require_once("C:\\Xamp\htdocs\Projet\Friends\\friends_func.php");
phpHead();
$num = NumSubscriptions();
subscriptionsPage ($num);