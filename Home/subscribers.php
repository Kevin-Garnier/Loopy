<?php
//Affiche le nombre et les abonnes d'un utilisateur
require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\view.php");
require_once("C:\\Xamp\htdocs\Projet\Friends\\friends_func.php");
phpHead();
$num = numSubscribers();
subscribersPage ($num);