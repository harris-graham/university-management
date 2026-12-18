<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-primary font-weight-bold my-5">AJOUT D'EXAMEN  (<?=$_GET['codeniv']?> <?=$_GET['codemen']?>)</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="ajouterexam.php" method="post">
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Annee universitaire :</label>
            <div class="col-sm-8">
              <?php
                $query='SELECT*FROM anneeuniv ORDER BY AnneeUniv DESC';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($anneeuniv=mysqli_fetch_array($result)):
              ?>
              <input class="form-control bg-primary text-center text-light" name="anneeuniv" value="<?=$anneeuniv['AnneeUniv']?>" readonly>
              <?php
                endwhile;
              ?>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Niveau requis :</label>
            <div class="col-sm-8">
              <input class="form-control" name="niveauexam" value="<?=$_GET['codeniv']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Mention requise :</label>
            <div class="col-sm-8">
              <input class="form-control" name="mentionexam" value="<?=$_GET['codemen']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Matiere :</label>
            <div class="col-sm-8">
              <select class="form-control" name="matiereexam" autofocus required>
                <option disabled selected hidden>Selectionner la matiere</option>
                <?php
                  $query='SELECT*FROM matiere WHERE CodeNiveau="'.$_GET['codeniv'].'"AND CodeMention="'.$_GET['codemen'].'"';
                  $result=mysqli_query($db,$query)or die(mysqli_error($db));
                  while($matiere=mysqli_fetch_assoc($result)):
                ?>
                <option value="<?=$matiere['CodeMatiere']?>"><?=$matiere['NomMatiere']?></option>
                <?php
                  endwhile;
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Date de l'examen :</label>
            <div class="col-sm-8">
              <input type="date" class="form-control" name="dateexam" placeholder="Date de l'examen" required>
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-primary btn-lg bg-gradient-primary" value="Confirmer l'examen">
              <a href="examen.php?codeniv=<?=$_GET['codeniv']?>&codemen=<?=$_GET['codemen']?>" class="btn btn-secondary btn-lg">Annuler</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>