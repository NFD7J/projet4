<?php
if(!empty($_POST["societe"]) && !empty($_POST["adresse"]) && !empty($_POST["code_postale"]) && !empty($_POST["ville"])){
    
    $sql = "INSERT INTO fournisseurs (societe,adresse,code_postale,ville) VALUES (:societe, :adresse, :code_postale, :ville)";
    $prepare = $pdo->prepare($sql);
    $prepare->execute([
        ":societe" => $_POST["societe"],
        ":adresse" => $_POST["adresse"],
        ":code_postale" => $_POST["code_postale"],
        ":ville" => $_POST["ville"]
    ]);
    
    header("Location: index.php?selection=fournisseurs");
    exit();

}else{
    header("Location: index.php?page=ajouter_fournisseur");
}
?>