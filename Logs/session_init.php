<?php 
require_once("C:\\Xamp\htdocs\Projet\Library\\connection.php");
    function session_init($connection,$id,$isAdmin) {
        session_start();
            $_SESSION["connected"]=true;
            $line["connected"]=1;
            $_SESSION["id"]=$id;
            $_SESSION["last_activity"]=time();
            $_SESSION["isAdmin"]=$isAdmin;
            $reqConnected='UPDATE users SET connected=1 WHERE id='.$_SESSION['id'].';';
            mysqli_query($connection,$reqConnected);
            disconnect($connection,"");
    }