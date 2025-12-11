<?php 
$sql = "SELECT * FROM fournisseurs WHERE id=:id";
$prepare = $pdo->prepare($sql);
$prepare->execute(["id" => $_GET["id"]]);
$fournisseurs = $prepare->fetch(PDO::FETCH_ASSOC);
?>

<div class="container">
    <?php require("view/lien.php") ?>
  <h2>Modifier fournisseur</h2>

  <form action="index.php?traitement=modif_fournisseurs_traitement" method="post">
    <!-- Société -->
    <div class="mb-3">
      <label for="societe" class="form-label">Société</label>
      <input type="text" class="form-control" id="societe" name="societe" value="<?php echo $fournisseurs["societe"] ?>" required>
    </div>

    <!-- Adresse -->
    <div class="mb-3">
      <label for="adresse" class="form-label">Adresse</label>
      <input type="text" class="form-control" id="adresse" name="adresse" value="<?php echo $fournisseurs["adresse"] ?>" required>
    </div>

    <!-- Code postal -->
    <div class="mb-3">
      <label for="code_postale" class="form-label">Code postal</label>
      <input type="text" class="form-control" id="code_postale" name="code_postale" value="<?php echo $fournisseurs["code_postale"] ?>" required>
    </div>

    <!-- Ville -->
    <div class="mb-3">
      <label for="ville" class="form-label">Ville</label>
      <input type="text" class="form-control" id="ville" name="ville" value="<?php echo $fournisseurs["ville"] ?>" required>
    </div>

    <!-- Commentaire -->
    <div class="mb-3">
      <label for="commentaire" class="form-label">Commentaire</label>
      <textarea class="form-control" id="commentaire" name="commentaire" rows="3"><?php echo $fournisseurs["commentaire"] ?></textarea>
    </div>

    <input type="hidden" name="id" value="<?php echo $_GET["id"] ?>">

    <!-- Bouton -->
    <button type="submit" class="btn btn-primary">Ajouter</button>
  </form>
</div>