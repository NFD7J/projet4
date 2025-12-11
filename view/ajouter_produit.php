<?php
$sql = "SELECT * FROM fournisseurs";
$prepare = $pdo->prepare($sql);
$prepare->execute();
$fournisseurs = $prepare->fetchALL(PDO::FETCH_ASSOC); 
?>

<div class="container">
    <?php require("view/lien.php") ?>
    <h2>Ajouter Produit</h2>
  <form action="index.php?traitement=add_produit_traitement" method="post">
    <!-- Référence -->
    <div class="mb-3">
      <label for="reference" class="form-label">Référence</label>
      <input type="text" class="form-control" id="reference" name="reference" placeholder="Ex : PRD001" required>
    </div>

    <!-- Nom -->
    <div class="mb-3">
      <label for="nom" class="form-label">Nom du produit</label>
      <input type="text" class="form-control" id="nom" name="nom" placeholder="Nom du produit" required>
    </div>

    <!-- Quantité -->
    <div class="mb-3">
      <label for="quantite" class="form-label">Quantité</label>
      <input type="number" class="form-control" id="quantite" name="quantite" min="1" placeholder="0" required>
    </div>

    <!-- Commentaire -->
    <div class="mb-3">
      <label for="commentaire" class="form-label">Commentaire</label>
      <textarea class="form-control" id="commentaire" name="commentaire" rows="3" placeholder="Ajoutez un commentaire"></textarea>
    </div>

    <!-- Fournisseur -->
    <div class="mb-3">
      <label for="fournisseur" class="form-label">Fournisseur</label>
      <select class="form-select" id="fournisseur" name="fournisseur" required>
        <option value="" selected disabled>Choisissez un fournisseur</option>
        <?php foreach($fournisseurs as $fournisseur): ?>
          <option value="<?php echo $fournisseur["id"] ?>"><?php echo $fournisseur["societe"] ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Bouton d'envoi -->
    <button type="submit" class="btn btn-primary">Ajouter le produit</button>
  </form>
</div>