<?php
//Affiche le nombre et les demandes d'abonnements
require_once("..\Library\\header.php");
require_once("..\Library\\view.php");
require_once("..\Friends\\friends_func.php");
phpHead();
$num = NumWaiting($_SESSION['id']);
waitingPage($num);
