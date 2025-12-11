<?php
if(!empty($_POST["societe"]) && !empty($_POST["adresse"]) && !empty($_POST["code_postale"]) && !empty($_POST["ville"])){
    var_dump($_POST);
    if(!empty($_POST["commentaire"])){
        $sql = "UPDATE fournisseurs SET societe=:societe, adresse=:adresse, code_postale=:code_postale, ville=:ville, commentaire=:commentaire WHERE id=:id";
        $prepare = $pdo->prepare($sql);
        $prepare->execute([
            "societe" => $_POST["societe"],
            "adresse" => $_POST["adresse"],
            "code_postale" => $_POST["code_postale"],
            "ville" => $_POST["ville"],
            "commentaire" => $_POST["commentaire"],
            "id" => $_POST["id"]
        ]);
    }else{
        $sql = "UPDATE fournisseurs SET societe=:societe, adresse=:adresse, code_postale=:code_postale, ville=:ville WHERE id=:id";
        $prepare = $pdo->prepare($sql);
        $prepare->execute([
            "societe" => $_POST["societe"],
            "adresse" => $_POST["adresse"],
            "code_postale" => $_POST["code_postale"],
            "ville" => $_POST["ville"],
            "id" => $_POST["id"]
        ]);
    }

    header("Location: index.php?selection=fournisseurs");
    exit;

}else{
    header("Location: index.php?page=modifier_fournisseurs&id=" . $_POST["id"]);
}
?>