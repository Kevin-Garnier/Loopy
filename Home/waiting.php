<?php
//Affiche le nombre et les demandes d'abonnements
require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\view.php");
require_once("C:\\Xamp\htdocs\Projet\Friends\\friends_func.php");
phpHead();
$num = NumWaiting($_SESSION['id']);
waitingPage($num);