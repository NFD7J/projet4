<?php
if(!empty($_POST["reference"]) && !empty($_POST["nom"]) && !empty($_POST["quantite"]) && !empty($_POST["fournisseurs"])){
    
    $sql = "INSERT INTO produits (reference, nom, quantité, commentaire, id_fournisseurs) VALUES (:reference, :nom, :quantité, :commentaire, :id_fournisseurs)";
    $prepare = $pdo->prepare($sql);
    $prepare->execute([
        ":reference" => $_POST["reference"],
        ":nom" => $_POST["nom"],
        ":quantité" => $_POST["quantité"],
        ":commentaire" => $_POST["commentaire"],
        ":id_fournisseurs" => $_POST["fournisseurs"]
    ]);

    header("Location: index.php");
    exit;

}else{
    header("Location: index.php?page=ajouter_produit");
}
?>