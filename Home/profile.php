<?php
//Page de profile du site
    require_once("C:\\Xamp\htdocs\Projet\Library\\header.php");
    require_once("C:\\Xamp\htdocs\Projet\Library\\view.php");
    require_once("C:\\Xamp\htdocs\Projet\Library\data_Treatment.php");
    require_once("C:\\Xamp\htdocs\Projet\Library\\ConstructionPage.php");
    phpHead();
    $data=$_GET;
    preTreatment($data);
    $connection=connect("Localhost","root","","social");
    $id_user = getIdByNickname($data['nickname']);
    profilePage($data,$id_user);
?>