<?php
//Gere le login
require_once("C:\\Xamp\htdocs\Projet\Library\\create_form.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\connection.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\form_valid_login.php");
require_once("session_init.php");
$REQUIRES=consRequire(array("email","password"));
$data=$_POST;
preTreatment($data);
$errors=array();
$ok=verifierRequire($REQUIRES,$data,$errors);
if(empty($data)) {
    ErrorformLogin("login.php",0);
    exit;
}  
else {
$connection=connect("localhost","root","","social");
$req='SELECT id,admin_user,password FROM users WHERE mail=\''.$data["email"].'\';';
$results = mysqli_query($connection, $req);
if(!$results) {
    ErrorformLogin("login.php",2);
    disconnect($connection,$results);
    exit;
}
$line=mysqli_fetch_assoc($results);
preTreatment($line);
    if(empty($line)) {
        ErrorformLogin("login.php",2);
        exit;
    } else {
        $password=mysqli_real_escape_string($connection,$data["password"]);
        if(!pwdVerif($password,$line["password"])) {
            ErrorformLogin("login.php",3);
            disconnect($connection,$results);
            exit;
        } else {
            session_init($connection,$line["id"],$line["admin_user"]);
            header('Location:http://localhost/Projet/Home/');
         }
    }
}
