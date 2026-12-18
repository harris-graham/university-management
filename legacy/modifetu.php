<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-warning font-weight-bold my-5">MODIFICATION D'ETUDIANT</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="majetu.php" method="post">
          <?php
            $query='SELECT*FROM etudiant WHERE NumEtu="'.$_GET['numetu'].'"';
            $result=mysqli_query($db,$query)or die(mysqli_error($db));
            while($etudiant=mysqli_fetch_array($result)):
          ?>
          <input type="hidden" name="niveauetu" value="<?=$etudiant['CodeNiveau']?>">
          <input type="hidden" name="mentionetu" value="<?=$etudiant['CodeMention']?>">
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Numero d'inscription :</label>
            <div class="col-sm-8">
              <input class="form-control" name="numetu" value="<?=$etudiant['NumEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom :</label>
            <div class="col-sm-8">
              <input class="form-control" name="nometu" value="<?=$etudiant['NomEtu']?>" placeholder="Nom de l'etudiant" oninput="this.value=this.value.replace(/[^A-Za-z ']/g,'')" maxlength="20" autofocus required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Prenom :</label>
            <div class="col-sm-8">
              <input class="form-control" name="prenometu" value="<?=$etudiant['PrenomEtu']?>" placeholder="Prenom de l'etudiant" oninput="this.value=this.value.replace(/[^A-Za-z ']/g,'')" maxlength="25" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Date de naissance :</label>
            <div class="col-sm-8">
              <input type="date" class="form-control" name="datenaiss" value="<?=$etudiant['DateNaiss']?>" placeholder="Date de naissance de l'etudiant">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">CIN :</label>
            <div class="col-sm-8">
              <input class="form-control" name="cinetu" value="<?=$etudiant['CinEtu']?>" placeholder="Numero du CIN de l'etudiant" oninput="this.value=this.value.replace(/[^0-9]/g,'')" maxlength="12">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Sexe :</label>
            <div class="col-sm-8">
              <select class="form-control" name="sexeetu" required>
                <option selected hidden><?=$etudiant['SexeEtu']?></option>
                <option value="Masculin">Masculin</option>
                <option value="Feminin">Feminin</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nationalite :</label>
            <div class="col-sm-8">
              <select class="form-control" name="nationetu" required>
                <option selected hidden><?=$etudiant['NationEtu']?></option>
                <option value="Malagasy">Malagasy</option>
                <option value="Autre">Autre</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Telephone :</label>
            <div class="col-sm-8">
              <input class="form-control" name="teletu" value="<?=$etudiant['TelEtu']?>" placeholder="Numero telephone de l'etudiant" oninput="this.value=this.value.replace(/[^0-9+]/g,'')" maxlength="13">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Adresse :</label>
            <div class="col-sm-8">
              <input class="form-control" name="adresseetu" value="<?=$etudiant['AdresseEtu']?>" placeholder="Adresse de l'etudiant" maxlength="30">
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-warning btn-lg bg-gradient-warning" value="Appliquer les modifications">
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