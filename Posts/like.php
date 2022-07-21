<?php
    require_once("C:\\Xamp\htdocs\Projet\Library\\form_valid.php"); 
    require_once("C:\\Xamp\htdocs\Projet\Library\data_Treatment.php");
    require_once("C:\\Xamp\htdocs\Projet\Library\header.php");
    require_once("C:\\Xamp\htdocs\Projet\Library\connection.php");
    phphead();
    $data=$_GET;
    preTreatment($data);

    if (!empty($data)) {
        $connection=connect("localhost","root","","social");
        $req='SELECT id from likes WHERE id_post='.$data['post'].' AND id_user='.$_SESSION["id"].';';
        $results=mysqli_query($connection,$req);
        if(!$results || mysqli_fetch_assoc($results)==0) {
            $req2='INSERT INTO likes (id_user,id_post) VALUES ('.$_SESSION["id"].','.$data["post"].');';
            mysqli_query($connection,$req2);
            disconnect($connection,"");
            header('Location:http://localhost/Projet/Posts/post.php?id='.$data["post"]);
            exit;
        }else{
            $req2='DELETE FROM likes WHERE id_post='.$data['post'].';';
            mysqli_query($connection,$req2);
            disconnect($connection,"");
            header('Location:http://localhost/Projet/Posts/post.php?id='.$data["post"]);
            exit;
        }
    }
    header('Location:http://localhost/Projet/Home/home.php');
    exit;
?>