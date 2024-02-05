<?php
//S'occupe de mettre un utilisateur admin
require_once("../Library/data_Treatment.php");
require_once("../Library/header.php");
require_once("../Library/connection.php");
require_once("../constants.php")
phpHead();
$data=$_POST;
preTreatment($data);
if ( !isset($data) || empty($data["oldPage"]) || empty($data["id_user"]) ) {
    header('Location:http:'.$_SERVER['HTTP_HOST'].'Home/');
    exit;
}
$connection=connect("localhost","root","","social");
$req='UPDATE users SET admin_user=TRUE WHERE id='.$data["id_user"].';';
mysqli_query($connection,$req);
disconnect($connection,"");
header('Location:' . urldecode($data["oldPage"]));
