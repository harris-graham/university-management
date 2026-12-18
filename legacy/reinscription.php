<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-success font-weight-bold my-5">REINSCRIPTION</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <?php
          $query='SELECT*FROM etudiant e JOIN niveau n ON e.CodeNiveau=n.CodeNiveau WHERE e.NumEtu="'.$_GET['numetu'].'"';
          $result=mysqli_query($db,$query)or die(mysqli_error($db));
          while($etudiant=mysqli_fetch_array($result)):
        ?>
        <form action="reinscrire.php?codeniv=<?=$etudiant['CodeNiveau']?>&codemen=<?=$etudiant['CodeMention']?>" method="post">
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Annee universitaire :</label>
            <div class="col-sm-8">
              <?php
                $query='SELECT*FROM anneeuniv';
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
            <label class="col-sm-4 col-form-label">Niveau :</label>
            <div class="col-sm-8">
              <select class="form-control" name="niveauetu" autofocus required>
                <option selected hidden><?=$etudiant['CodeNiveau']?></option>
                <?php
                  $query='SELECT*FROM niveau WHERE NumNiveau>="'.$etudiant['NumNiveau'].'"LIMIT 2';
                  $result=mysqli_query($db,$query)or die(mysqli_error($db));
                  while($niveau=mysqli_fetch_assoc($result)):
                ?>
                <option value="<?=$niveau['CodeNiveau']?>"><?=$niveau['CodeNiveau']?> (<?=$niveau['NomNiveau']?>)</option>
                <?php
                  endwhile;
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Mention :</label>
            <div class="col-sm-8">
              <input class="form-control" name="mentionetu" value="<?=$etudiant['CodeMention']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Numero d'inscription :</label>
            <div class="col-sm-8">
              <input class="form-control" name="numetu" value="<?=$etudiant['NumEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom :</label>
            <div class="col-sm-8">
              <input class="form-control" name="nometu" value="<?=$etudiant['NomEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Prenom :</label>
            <div class="col-sm-8">
              <input class="form-control" name="prenometu" value="<?=$etudiant['PrenomEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nouvelle date d'inscription :</label>
            <div class="col-sm-8">
              <input type="date" class="form-control" name="dateinscr" placeholder="Date d'inscription" required>
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-success btn-lg bg-gradient-success" value="Reinscrire l'etudiant">
              <a href="etudiant.php?codeniv=<?=$etudiant['CodeNiveau']?>&codemen=<?=$etudiant['CodeMention']?>" class="btn btn-secondary btn-lg">Annuler</a>
            </div>
          </div>
        </form>
        <?php
          endwhile;
        ?>
      </div>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>