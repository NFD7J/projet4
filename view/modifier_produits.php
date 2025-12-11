<?php
$sql = "SELECT * FROM fournisseurs";
$prepare = $pdo->prepare($sql);
$prepare->execute();
$fournisseurs = $prepare->fetchALL(PDO::FETCH_ASSOC); 

$sql = "SELECT * FROM produits WHERE id=:id";
$prepare = $pdo->prepare($sql);
$prepare->execute(["id" => $_GET["id"]]);
$produit = $prepare->fetch(PDO::FETCH_ASSOC);
?>

<div class="container">
    <?php require("view/lien.php") ?>
    <h2>Modifier Produit</h2>
  <form action="index.php?traitement=modif_produits_traitement" method="post">
    <!-- Référence -->
    <div class="mb-3">
      <label for="reference" class="form-label">Référence</label>
      <input type="text" class="form-control" id="reference" name="reference" value="<?php echo $produit["reference"] ?>" required>
    </div>

    <!-- Nom -->
    <div class="mb-3">
      <label for="nom" class="form-label">Nom du produit</label>
      <input type="text" class="form-control" id="nom" name="nom" value="<?php echo $produit["nom"] ?>" required>
    </div>

    <!-- Quantité -->
    <div class="mb-3">
      <label for="quantite" class="form-label">Quantité</label>
      <input type="number" class="form-control" id="quantite" name="quantite" min="1" value="<?php echo $produit["quantite"] ?>" required>
    </div>

    <!-- Commentaire -->
    <div class="mb-3">
      <label for="commentaire" class="form-label">Commentaire</label>
      <textarea class="form-control" id="commentaire" name="commentaire" rows="3"><?php echo $produit["commentaire"] ?></textarea>
    </div>

    <!-- Fournisseur -->
    <div class="mb-3">
      <label for="fournisseur" class="form-label">Fournisseur</label>
      <select class="form-select" id="fournisseur" name="fournisseurs" required>
        <option value="" selected disabled>Choisissez un fournisseur</option>
        <?php foreach($fournisseurs as $fournisseur): ?>
            <?php if($fournisseur["id"] == $produit["id_fournisseurs"]): ?>
                <option value="<?php echo $fournisseur["id"] ?>" selected><?php echo $fournisseur["societe"] ?></option>
            <?php else: ?>
                <option value="<?php echo $fournisseur["id"] ?>"><?php echo $fournisseur["societe"] ?></option>
            <?php endif; ?>
        <?php endforeach; ?>
      </select>
    </div>

    <input type="hidden" name="id" value="<?php echo $_GET["id"] ?>">
    <!-- Bouton d'envoi -->
    <button type="submit" class="btn btn-primary">Ajouter le produit</button>
  </form>
</div>