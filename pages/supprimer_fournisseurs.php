<?php
$sql = "DELETE FROM fournisseurs WHERE id=:id";
$prepare = $pdo->prepare($sql);
$prepare->execute([
    ":id"=>$_GET["id"]
]);
header("Location:index.php?selection=fournisseurs"); 
?>