<?php
//S'occupe de mettre un utilisateur admin 
require_once("C:\\Xamp\htdocs\Projet\Library\\data_Treatment.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\connection.php");
phpHead();
$data=$_POST;
preTreatment($data);
if ( !isset($data) || empty($data["oldPage"]) || empty($data["id_user"]) ) {
    header('Location:http://localhost/Projet/Home/');
    exit;
}
$connection=connect("localhost","root","","social");
$req='UPDATE users SET admin_user=TRUE WHERE id='.$data["id_user"].';';
mysqli_query($connection,$req);
disconnect($connection,"");
header('Location:' . urldecode($data["oldPage"]));