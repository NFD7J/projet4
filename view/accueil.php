<?php 
if(isset($_GET["selection"]) && $_GET["selection"]=="fournisseurs"){
    $selection = "fournisseurs";
    $sql = "SELECT * FROM $selection";
}else{
    $selection = "produits";
    $sql = "SELECT p.id,p.reference,p.quantité,p.commentaire,f.societe FROM produits p JOIN fournisseurs f ON p.id_fournisseurs=f.id";
}
$prepare = $pdo->prepare($sql);
$prepare->execute();
$elements = $prepare->fetchALL(PDO::FETCH_ASSOC);
?>
<div class="container mt-5">
    <table class="table table-striped table-bordered">
        <thead>

            <tr>
                
                <?php if($selection == "fournisseurs"){foreach($elements[0] as $index => $valeur): ?>
                    <th><?php echo $index ?></th>
                <?php endforeach;}else{?>
                    <th>#</th>
                    <th>référence</th>
                    <th>nom</th>
                    <th>quantité</th>
                    <th>commentaire</th>
                    <th>fournisseur</th>
                <?php }?>
            </tr>

        </thead>
        <tbody>

            <?php foreach($elements as $element): ?>
            <tr>
                <?php foreach($element as $valeur): ?>
                    <td><?php echo $valeur ?></td>
                <?php endforeach; ?>
                <td class="text-end">
                    <button class="btn btn-primary btn-sm">Modifier</button>
                    <button class="btn btn-danger btn-sm">Supprimer</button>
                </td>
            </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>