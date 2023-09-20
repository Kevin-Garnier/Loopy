<?php
//Affiche le nombre et les abonnements de l'utilisateur
require_once("..\Library\\header.php");
require_once("..\Library\\view.php");
require_once("..\Friends\\friends_func.php");
phpHead();
$num = NumSubscriptions();
subscriptionsPage ($num);
