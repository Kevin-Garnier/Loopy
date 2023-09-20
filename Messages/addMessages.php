<?php
//page de recuperation du message <form> en post et l'ajoute a la bd
require_once("..\Library\\data_Treatment.php");
require_once("..\Library\\header.php");
require_once("..\Library\\connection.php");
phphead();
$data=$_POST;
preTreatment($data);
if (isset($data)) {
    $connection=connect("localhost","root","","social");
    $req='INSERT INTO messages (id_user,id_toUser,content) VALUES ('.$data["id_user"].','.$data["id_toUser"].',"'.$data["content"].'");';
    $results=mysqli_query($connection,$req);
    if ($results) {
       $req='INSERT INTO notifications (id_oUser,id_user,type) VALUES ('.$data["id_user"].','.$data["id_toUser"].',2);';
       mysqli_query($connection,$req);
    }
    disconnect($connection,$results);
    header('Location: direct.php?to='.$data["nickname"]);
    exit;
    }
header('Location:http://localhost/Projet/messages.php');
