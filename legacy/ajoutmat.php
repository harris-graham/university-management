<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-primary font-weight-bold my-5">AJOUT DE MATIERE (<?=$_GET['codeniv']?> <?=$_GET['codemen']?>)</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="ajoutermat.php" method="post">
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Code de la matiere :</label>
            <div class="col-sm-8">
              <input class="form-control" name="codemat" placeholder="Abreviation de la matiere en majuscule" oninput="this.value=this.value.replace(/[^A-Za-z0-9]/g,'')" maxlength="4" autofocus required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom de la matiere :</label>
            <div class="col-sm-8">
              <input class="form-control" name="nommat" placeholder="Nom de la matiere" oninput="this.value=this.value.replace(/[^A-Za-z 0-9-'/()]/g,'')" maxlength="50" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Coefficient :</label>
            <div class="col-sm-8">
              <input class="form-control" name="coeffmat" placeholder="Coefficient de la matiere" oninput="this.value=this.value.replace(/[^2-9]/g,'')" maxlength="1" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Niveau requis :</label>
            <div class="col-sm-8">
              <input class="form-control" name="niveaumat" value="<?=$_GET['codeniv']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Mention requise :</label>
            <div class="col-sm-8">
              <input class="form-control" name="mentionmat" value="<?=$_GET['codemen']?>" readonly>
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-primary btn-lg bg-gradient-primary" value="Ajouter la matiere">
              <a href="matiere.php?codeniv=<?=$_GET['codeniv']?>&codemen=<?=$_GET['codemen']?>" class="btn btn-secondary btn-lg">Annuler</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>