<?php
if(!empty($_POST["reference"]) && !empty($_POST["nom"]) && !empty($_POST["quantite"]) && !empty($_POST["fournisseur"])){
    
    if(!empty($_POST["commentaire"])){
        $commentaire = $_POST["commentaire"];
    }else{
        $commentaire = " ";
    }
    $sql = "INSERT INTO produits (reference, nom, quantite, commentaire, id_fournisseurs) VALUES (:reference, :nom, :quantite, :commentaire, :id_fournisseurs)";
    $prepare = $pdo->prepare($sql);
    $prepare->execute([
        ":reference" => $_POST["reference"],
        ":nom" => $_POST["nom"],
        ":quantite" => $_POST["quantite"],
        ":commentaire" => $commentaire,
        ":id_fournisseurs" => $_POST["fournisseur"]
    ]);

    header("Location: index.php");
    exit;

}else{
    header("Location: index.php?page=ajouter_produit");
}
?>