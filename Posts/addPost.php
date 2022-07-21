<?php 
    require_once("C:\\Xamp\htdocs\Projet\Library\\form_valid.php");   //à modifier si besoin de ton coté
    require_once("C:\\Xamp\htdocs\Projet\Library\header.php");   //à modifier si besoin de ton coté
    require_once("C:\\Xamp\htdocs\Projet\Library\connection.php");//à modifier si besoin de ton coté
    phpHead();
    $REQUIRE=consRequire(array("text")); 
    $data=$_POST;
    preTreatment($data);
    $error=array();
    $ok=verifierRequire($REQUIRE,$data,$error);

    if(isset($data['form_post']) ){
        $text = $data['text'];
    }

    if(isset($data) && !empty($text)){
        $connection=connect("localhost","root","","social");
        $req='INSERT INTO posts (id_user,content) VALUES ('.$_SESSION["id"].',"'.$data["text"].'");'; 
        $results=mysqli_query($connection,$req);
        if(!$results) {
            disconnect($connection,$results);
            exit;
        } else {
            $last_id_post = mysqli_insert_id($connection);
            if(isset($_FILES['image']) AND !empty(($_FILES['image']['tmp_name'])) ){
                //Mettre l'image dans un dossier du serveur 
                if (exif_imagetype($_FILES['image']['tmp_name']) === 2){ //Images en format jpeg
                    $chemin = 'C:\Xamp\htdocs\Projet\Posts\Images_post\\'.$last_id_post.'.jpg'; // image aura pour nom l'id du post 
                    move_uploaded_file($_FILES['image']['tmp_name'],$chemin); //déplacer le fichier dans le dossier image_post du serveur
                    $req ='UPDATE posts SET image_name = "'.$last_id_post.'.jpg" WHERE id ='.$last_id_post.';';


                }else if (exif_imagetype($_FILES['image']['tmp_name']) === 3){ //Images en format png
                    $chemin = 'C:\Xamp\htdocs\Projet\Posts\Images_post\\'.$last_id_post.'.png';
                    move_uploaded_file($_FILES['image']['tmp_name'],$chemin);
                    $req ='UPDATE posts SET image_name = "'.$last_id_post.'.png"  WHERE id ='.$last_id_post.';';
                }else{
                    $erreur = "Votre image doit être en format jgep ou png.";
                }
                $results=mysqli_query($connection,$req);
                if(!$results) {
                    disconnect($connection,$results);
                    exit;
                }
            }
            header('Location:http://localhost/Projet/Home/home.php');
        exit;
        
        }
    }
    header('Location:http://localhost/Projet/Home/home.php');
?>  