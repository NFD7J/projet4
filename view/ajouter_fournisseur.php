<div class="container">
    <?php require("view/lien.php") ?>
  <h2>Ajouter un fournisseur</h2>

  <form action="index.php?traitement=add_fournisseur_traitement" method="post">
    <!-- Société -->
    <div class="mb-3">
      <label for="societe" class="form-label">Société</label>
      <input type="text" class="form-control" id="societe" name="societe" placeholder="Nom de la société" required>
    </div>

    <!-- Adresse -->
    <div class="mb-3">
      <label for="adresse" class="form-label">Adresse</label>
      <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Adresse complète" required>
    </div>

    <!-- Code postal -->
    <div class="mb-3">
      <label for="code_postale" class="form-label">Code postal</label>
      <input type="text" class="form-control" id="code_postale" name="code_postale" placeholder="Ex : 75001" required>
    </div>

    <!-- Ville -->
    <div class="mb-3">
      <label for="ville" class="form-label">Ville</label>
      <input type="text" class="form-control" id="ville" name="ville" placeholder="Ville" required>
    </div>

    <!-- Commentaire -->
    <div class="mb-3">
      <label for="commentaire" class="form-label">Commentaire</label>
      <textarea class="form-control" id="commentaire" name="commentaire" rows="3" placeholder="Ajouter un commentaire..."></textarea>
    </div>

    <!-- Bouton -->
    <button type="submit" class="btn btn-primary">Ajouter</button>
  </form>
</div>