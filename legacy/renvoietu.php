<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-danger font-weight-bold my-5">RENVOI D'ETUDIANT</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="renvoyeretu.php" method="post">
          <?php
            $query='SELECT*FROM etudiant WHERE NumEtu="'.$_GET['numetu'].'"';
            $result=mysqli_query($db,$query)or die(mysqli_error($db));
            while($etudiant=mysqli_fetch_array($result)):
          ?>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Numero d'inscription :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="numetu" value="<?=$etudiant['NumEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="nometu" value="<?=$etudiant['NomEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Prenom :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="prenometu" value="<?=$etudiant['PrenomEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Niveau :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="niveauetu" value="<?=$etudiant['CodeNiveau']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Mention :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="mentionetu" value="<?=$etudiant['CodeMention']?>" readonly>
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-danger btn-lg bg-gradient-danger" value="Renvoyer l'etudiant">
              <a href="etudiant.php?codeniv=<?=$etudiant['CodeNiveau']?>&codemen=<?=$etudiant['CodeMention']?>" class="btn btn-secondary btn-lg bg-gradient-secondary">Annuler</a>
            </div>
          </div>
          <?php
            endwhile;
          ?>
        </form>
      </div>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>