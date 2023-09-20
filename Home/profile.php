<?php
//Page de profile du site
    require_once("..\Library\\header.php");
    require_once("..\Library\\view.php");
    require_once("..\Library\data_Treatment.php");
    require_once("..\Library\\ConstructionPage.php");
    phpHead();
    $data=$_GET;
    preTreatment($data);
    $connection=connect("Localhost","root","","social");
    $id_user = getIdByNickname($data['nickname']);
    profilePage($data,$id_user);
?>
