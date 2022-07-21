<?php
//Affiche un post en particulier
    require_once("C:\\Xamp\htdocs\Projet\Library\\view.php");
    require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
    require_once("C:\\Xamp\htdocs\Projet\Library\data_Treatment.php");
    require_once("C:\\Xamp\htdocs\Projet\Library\\connection.php");
    phpHead();
    $data=$_GET;
    preTreatment($data);
    // On vérifie les infos qu'on reçoit via un GET
    if(empty($_GET['id']) ) {
        header('Location: http://localhost/Projet/Profile');
        exit;
    }
    $connection=connect("Localhost","root","","social");
    
    $req= 'SELECT * FROM users U, posts P
                WHERE P.id='.$data['id'].';';
    $results = mysqli_query($connection, $req);
    if (!$results) {
        header('Location: http://localhost/Projet/Home/home.php');
        exit;
    }
    $line = mysqli_fetch_assoc($results);
    preTreatment($line);
    disconnect($connection, $results);
    postPage($line);
    

