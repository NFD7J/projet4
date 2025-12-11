<?php 
if(isset($_GET["selection"]) && $_GET["selection"]=="fournisseurs"){
    $selection = "fournisseurs";
    $sql = "SELECT * FROM $selection";
}else{
    $selection = "produits";
    $sql = "SELECT p.id as '#',p.reference,p.nom,p.quantite,p.commentaire,f.societe as fournisseur FROM produits p JOIN fournisseurs f ON p.id_fournisseurs=f.id";
}
$prepare = $pdo->prepare($sql);
$prepare->execute();
$elements = $prepare->fetchALL(PDO::FETCH_ASSOC);
?>
<div class="container mt-5" style="min-height: 50vh;">
    <?php require("view/lien.php")?>
    <table class="table table-striped table-bordered mt-3">
        <thead>

            <tr>
                
                <?php foreach($elements[0] as $index => $valeur): ?>
                    <th><?php echo $index ?></th>
                <?php endforeach;?>
                <th></th>
            </tr>

        </thead>
        <tbody>

            <?php foreach($elements as $element): ?>
            <tr>
                <?php foreach($element as $valeur): ?>
                    <td><?php echo $valeur ?></td>
                <?php endforeach; ?>
                <td class="text-end">
                    <a href="index.php?page=modifier_<?php echo $selection ?>&id=<?php if($selection=="fournisseurs"){ echo $element["id"];}else{ echo $element["#"];} ?>" class="btn btn-primary"><i class="fa-solid fa-pencil"></i></a>
                    <a href="index.php?traitement=supprimer_<?php echo $selection ?>&id=<?php if($selection=="fournisseurs"){ echo $element["id"];}else{ echo $element["#"];} ?>" class="btn btn-danger"><i class="fa-solid fa-trash-can"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>