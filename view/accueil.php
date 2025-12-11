<?php 
if(isset($_GET["selection"]) && $_GET["selection"]=="fournisseurs"){
    $selection = "fournisseurs";
    $sql = "SELECT * FROM $selection";
}else{
    $selection = "produits";
    $sql = "SELECT p.id as '#',p.reference,p.nom,p.quantité,p.commentaire,f.societe as fournisseur FROM produits p JOIN fournisseurs f ON p.id_fournisseurs=f.id";
}
$prepare = $pdo->prepare($sql);
$prepare->execute();
$elements = $prepare->fetchALL(PDO::FETCH_ASSOC);
?>
<div class="container mt-5" style="min-height: 50vh;">

    <span class="dropdown">
        <a class="dropdown-toggle text-primary" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Produits
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Lister</a></li>
            <li><a class="dropdown-item" href="#">ajouter</a></li>
        </ul>
    </span>

    <span class="dropdown ms-4">
        <a class="dropdown-toggle text-primary" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Fournisseurs
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Lister</a></li>
            <li><a class="dropdown-item" href="#">ajouter</a></li>
        </ul>
    </span>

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
                    <button class="btn btn-primary btn-sm"><i class="fa-solid fa-pencil"></i></button>
                    <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>