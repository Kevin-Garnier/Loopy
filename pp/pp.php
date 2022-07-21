<?php
require_once("C:\\Xamp\htdocs\Projet\Library\\form_valid.php");   //à modifier si besoin de ton coté
require_once("C:\\Xamp\htdocs\Projet\Library\header.php");   //à modifier si besoin de ton coté
require_once("C:\\Xamp\htdocs\Projet\Library\connection.php");//à modifier si besoin de ton coté
phpHead();
$data=$_POST;
preTreatment($data);
if(empty($_FILES)){
    header('Location:http://localhost/Projet/Home/home.php');
}
$id=random_int(0,4294967295);
$connection=connect("localhost","root","","social");
if(isset($_FILES['image']) AND !empty(($_FILES['image']['tmp_name'])) ){
    //Mettre l'image dans un dossier du serveur 
    if (exif_imagetype($_FILES['image']['tmp_name']) === 2){ //Images en format jpeg
         $chemin = 'C:\\Xamp\\htdocs\\Projet\pp\\'.$id.'.jpg'; // image aura pour nom l'id du post 
        move_uploaded_file($_FILES['image']['tmp_name'],$chemin); //déplacer le fichier dans le dossier image_post du serveur
        $req ='UPDATE pp SET pp_path = "'.$id.'.jpg"  WHERE id_user ='.$_SESSION['id'].';';


    }else if (exif_imagetype($_FILES['image']['tmp_name']) === 3){ //Images en format png
        $chemin = 'C:\\Xamp\\htdocs\\Projet\pp\\'.$id.'.png';
        move_uploaded_file($_FILES['image']['tmp_name'],$chemin);
        $req ='UPDATE pp SET pp_path = "'.$id.'.png"  WHERE id_user ='.$_SESSION['id'].';';
    }else{
        $erreur = "Votre image doit être en format jgep ou png.";
    }
    mysqli_query($connection,$req);
}
disconnect($connection,"");
header('Location:http://localhost/Projet/Home/profile.php?nickname='.$data['nickname']);
exit;
?>  