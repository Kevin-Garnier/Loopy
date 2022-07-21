<?php
require_once("C:\\Xamp\htdocs\Projet\Library\\create_form_sign_up.php"); //à modifier si besoin de ton coté
require_once("C:\\Xamp\htdocs\Projet\Library\\form_valid_sign_up.php");   //à modifier si besoin de ton coté
require_once("C:\\Xamp\htdocs\Projet\Library\\connection.php");
require_once("session_init.php");
$REQUIRE = consRequire(array("firstname", "lastname", "nickname", "email", "birthday", "sexe", "password", "confirmPassword"));
$data = $_POST;
preTreatment($data);
$error = array();
$ok = verifierRequire($REQUIRE, $data, $error);
$connection = connect("localhost", "root", "", "social");
if (empty($data)) { // Formulaire vide à remplir par l'utilisateur
    ErrorformSignUp("inscription.php", 0);
    exit;
}
if (isset($data['form_sign_up'])) {
    $firstname = $data['firstname'];
    $lastname = $data['lastname'];
    $nickname = $data['nickname'];
    $mail = $data['email'];
    $birth = $data['birthday'];
    $sexe = substr($data['sexe'], 0, 1);     //prend le premier caractère de la chaine de caractère 
    $password = $data['password'];
    $password2 = $data['confirmPassword'];
}

if (!$ok) { //Si tous les champs ne sont pas remplis
    ErrorformSignUp("inscription.php", 1);
    exit;
}

if (!valid_form()) { // si tous les champs sont remplis mais reste des erreurs
    ErrorformSignUp("inscription.php", 2);
} else {
    $req = 'INSERT INTO users(lastname,firstname,nickname,mail,birth,sexe,password) 
        VALUES (\'' . $lastname . '\',\'' . $firstname . '\',\'' . $nickname . '\',\'' . $mail . '\',\'' . $birth . '\',\'' . $sexe . '\',\'' . crypte($password) . '\');';

    $results = mysqli_query($connection, $req);

    if (!$results) { ?>
        <h1> SERVER ERROR </h1>
    <?php } else { 
            $req= 'SELECT id from users WHERE nickname LIKE \''.$nickname.'\';'; //= a la place de LIKE
            $results=mysqli_query($connection,$req);
            $line=mysqli_fetch_assoc($results);
            $req='INSERT INTO pp (id_user) VALUES ('.$line["id"].');';
            mysqli_query($connection,$req);
            session_init($connection,$line['id'],false);
            header('Location:http://localhost/Projet/Home/');
    }
}
?>