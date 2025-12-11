<?php
if(!empty($_POST["reference"]) && !empty($_POST["nom"]) && !empty($_POST["quantite"]) && !empty($_POST["fournisseurs"])){
    var_dump($_POST);
    if(!empty($_POST["commentaire"])){
        $sql = "UPDATE produits SET reference=:reference, nom=:nom, quantite=:quantite, commentaire=:commentaire, id_fournisseurs=:id_fournisseurs WHERE id=:id";
        $prepare = $pdo->prepare($sql);
        $prepare->execute([
            ":reference" => $_POST["reference"],
            ":nom" => $_POST["nom"],
            ":quantite" => $_POST["quantite"],
            ":commentaire" => $_POST["commentaire"],
            ":id_fournisseurs" => $_POST["fournisseurs"],
            ":id" => $_POST["id"]
        ]);
    }else{
        $sql = "UPDATE produits SET reference=:reference, nom=:nom, quantité=:quantité, id_fournisseurs=:id_fournisseurs WHERE id=:id";
        $prepare = $pdo->prepare($sql);
        $prepare->execute([
            ":reference" => $_POST["reference"],
            ":nom" => $_POST["nom"],
            ":quantité" => $_POST["quantite"],
            ":id_fournisseurs" => $_POST["fournisseurs"],
            ":id" => $_POST["id"]
        ]);
    }

    header("Location: index.php");
    exit;

}else{
    header("Location: index.php?page=modifier_produits&id=" . $_POST["id"]);
}
?>