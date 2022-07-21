<?php
//propre a chaque discussion entre users
//get pour afficher la page en question
//Affiche une discussion entre 2 utilisateurs
require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\view.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\data_Treatment.php");
require_once("C:\\Xamp\htdocs\Projet\Library\\connection.php");
phpHead();
$data = $_GET;
preTreatment($data);
$id_friend;
$connection = connect("Localhost", "root", "", "social");
$req = 'SELECT id FROM users WHERE nickname="' . $data["to"] . '";';
$results = mysqli_query($connection, $req);
if (!$results) {
    header('Location: http://localhost/Projet/Messages/messages.php');
    exit;
} else {
    $line = mysqli_fetch_assoc($results);
    preTreatment($line);
    if (isset($line["id"])) {
        $id_friend = $line["id"];
    }
}
$req = 'DELETE FROM notifications WHERE id_oUser=' . $id_friend . ' AND type=2;';
mysqli_query($connection, $req);
disconnect($connection, $results);
directPage($data["to"],$id_friend);