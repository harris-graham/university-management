<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-primary font-weight-bold my-5">INSCRIPTION</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="inscrire.php" method="post">
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Annee universitaire :</label>
            <div class="col-sm-8">
              <?php
                $query='SELECT*FROM anneeuniv ORDER BY AnneeUniv DESC LIMIT 1';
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
                <option disabled selected hidden>Selectionner le niveau</option>
                <?php
                  $query='SELECT*FROM niveau WHERE NumNiveau IN (1,4)';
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
              <select class="form-control" name="mentionetu" required>
                <option disabled selected hidden>Selectionner la mention</option>
                <?php
                  $query='SELECT*FROM mention';
                  $result=mysqli_query($db,$query)or die(mysqli_error($db));
                  while($mention=mysqli_fetch_assoc($result)):
                ?>
                <option value="<?=$mention['CodeMention']?>"><?=$mention['CodeMention']?> (<?=$mention['NomMention']?>)</option>
                <?php
                  endwhile;
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom :</label>
            <div class="col-sm-8">
              <input class="form-control" name="nometu" placeholder="Nom de l'etudiant" oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'')" maxlength="20" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Prenom :</label>
            <div class="col-sm-8">
              <input class="form-control" name="prenometu" placeholder="Prenom de l'etudiant" oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'')" maxlength="25" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Date de naissance :</label>
            <div class="col-sm-8">
              <input type="date" class="form-control" name="datenaiss" placeholder="Date de naissance de l'etudiant">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">CIN :</label>
            <div class="col-sm-8">
              <input class="form-control" name="cinetu" placeholder="Numero du CIN de l'etudiant" oninput="this.value=this.value.replace(/[^0-9]/g,'')" maxlength="12">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Sexe :</label>
            <div class="col-sm-8">
              <select class="form-control" name="sexeetu" required>
                <option disabled selected hidden>Selectionner le genre</option>
                <option value="Masculin">Masculin</option>
                <option value="Feminin">Feminin</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nationalite :</label>
            <div class="col-sm-8">
              <select class="form-control" name="nationetu" required>
                <option disabled selected hidden>Selectionner la nationalite</option>
                <option value="Malagasy">Malagasy</option>
                <option value="Autre">Autre</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Telephone :</label>
            <div class="col-sm-8">
              <input class="form-control" name="teletu" placeholder="Numero telephone de l'etudiant" oninput="this.value=this.value.replace(/[^0-9+]/g,'')" maxlength="13">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Adresse :</label>
            <div class="col-sm-8">
              <input class="form-control" name="adresseetu" placeholder="Adresse de l'etudiant" maxlength="30">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Date d'inscription :</label>
            <div class="col-sm-8">
              <input type="date" class="form-control" name="dateinscr" placeholder="Date d'inscription de l'etudiant">
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-primary btn-lg bg-gradient-primary" value="Inscrire l'etudiant">
              <a href="accueil.php" class="btn btn-secondary btn-lg bg-gradient-secondary">Annuler</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>