<?php
//Gere le logout
require_once("..\Library\\header.php");
require_once("..\Library\\connection.php");
phpHead();
if(isset($_SESSION["id"])) {
$connection=connect("localhost","root","","social");
$req='UPDATE users SET connected=0 WHERE id='.$_SESSION["id"].';';
mysqli_query($connection,$req);
disconnect($connection,"");
}
$_SESSION=array();
session_destroy();

header('Location: http://localhost/Projet/Logs/login.php');
