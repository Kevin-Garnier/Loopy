<?php
require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
require_once("C:\\Xamp\htdocs\Projet\Library\data_Treatment.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\connection.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\view.php");
phpHead();
$data=$_GET;
preTreatment($data);
// On vérifie les infos qu'on reçoit via un GET
if(empty($_GET['id']) ) {
    header('Location: http://localhost/Projet/Profile');
    exit;
}
$connection=connect("Localhost","root","","social");
    
$req= 'SELECT * FROM comments
                WHERE id='.$data['id'].';';
$results = mysqli_query($connection, $req);
if (!$results || mysqli_num_rows($results)==0) {
    header('Location: http://localhost/Projet/Home/admin.php');
    exit;
}
$line = mysqli_fetch_assoc($results);
preTreatment($line);
disconnect($connection, $results);
commentPage ($line);