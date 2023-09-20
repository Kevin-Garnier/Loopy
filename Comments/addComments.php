<?php
    require_once("..\Library\\form_valid.php");
    require_once("..\Library\data_Treatment.php");
    require_once("..\Library\header.php");
    require_once("..\Library\connection.php");
    phphead();
    $REQUIRE=consRequire(array("content"));
    $data=$_POST;
    preTreatment($data);
    $error=array();
    $ok=verifierRequire($REQUIRE,$data,$error);

    if ($ok) {
        $connection=connect("localhost","root","","social");
        $req='INSERT INTO comments (id_user,id_post,content) VALUES ('.$data["id_user"].','.$data["id_post"].',"'.$data["content"].'");';
        $results=mysqli_query($connection,$req);
        if ($results) {
            $req='INSERT INTO notifications (id_oUser,id_user,type) VALUES ('.$data["id_user"].','.$data["id_toUser"].',1);';
            $results=mysqli_query($connection,$req);
            header('Location:' . urldecode($data["oldPage"]));
        }
        disconnect($connection,$results);
        exit;
    }
?>
