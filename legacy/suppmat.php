<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-danger font-weight-bold my-5">SUPPRESSION DE MATIERE</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="effacermat.php" method="post">
          <?php
            $query='SELECT*FROM matiere ma JOIN niveau n ON ma.CodeNiveau=n.CodeNiveau JOIN mention me ON ma.CodeMention=me.CodeMention WHERE CodeMatiere="'.$_GET['codemat'].'"';
            $result=mysqli_query($db,$query)or die(mysqli_error($db));
            while($matiere=mysqli_fetch_array($result)):
          ?>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Code de la matiere :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="codemat" value="<?=$matiere['CodeMatiere']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom de la matiere :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="nommat" value="<?=$matiere['NomMatiere']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Coefficient :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" value="<?=$matiere['CoeffMatiere']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Niveau requis :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="niveaumat" value="<?=$matiere['CodeNiveau']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Mention requise :</label>
            <div class="col-sm-8">
              <input class="form-control-plaintext" name="mentionmat" value="<?=$matiere['CodeMention']?>" readonly>
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-danger btn-lg bg-gradient-danger" value="Supprimer la matiere">
              <a href="matiere.php?codeniv=<?=$matiere['CodeNiveau']?>&codemen=<?=$matiere['CodeMention']?>" class="btn btn-secondary btn-lg bg-gradient-secondary">Annuler</a>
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