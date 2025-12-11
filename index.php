<?php
include_once("lib/connect.php");

require_once("view/header.php");
if(isset($_GET["traitement"])){
    require("pages/".$_GET["traitement"].".php");
}

if(isset($_GET["page"])){
    require("view/".$_GET["page"].".php");
}else{
    require("view/accueil.php");
}

require_once("view/footer.php");
?>
