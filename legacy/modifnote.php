<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-warning font-weight-bold my-5">MODIFICATION DE NOTE</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="majnote.php" method="post">
          <?php
            $query='SELECT ex.CodeExam,ex.CodeNiveau,ex.CodeMention,m.NomMatiere,et.NumEtu,et.NomEtu,et.PrenomEtu,c.Note,ex.DateExam FROM etudiant et JOIN examen ex ON et.CodeNiveau=ex.CodeNiveau AND et.CodeMention=ex.CodeMention JOIN matiere m ON ex.CodeMatiere=m.CodeMatiere LEFT JOIN controle c ON et.NumEtu=c.NumEtu AND ex.CodeExam=c.CodeExam WHERE ex.CodeExam="'.$_GET['codeexam'].'"AND et.NumEtu="'.$_GET['numetu'].'"';
            $result=mysqli_query($db,$query)or die(mysqli_error($db));
            while($note=mysqli_fetch_array($result)):
          ?>
          <input type="hidden" name="codeexam" value="<?=$note['CodeExam']?>">
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Niveau :</label>
            <div class="col-sm-8">
              <input class="form-control" name="niveau" value="<?=$note['CodeNiveau']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Mention :</label>
            <div class="col-sm-8">
              <input class="form-control" name="mention" value="<?=$note['CodeMention']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom de la matiere :</label>
            <div class="col-sm-8">
              <input class="form-control" value="<?=$note['NomMatiere']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Numero de l'etudiant :</label>
            <div class="col-sm-8">
              <input class="form-control" name="numetu" value="<?=$note['NumEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom de l'etudiant :</label>
            <div class="col-sm-8">
              <input class="form-control" value="<?=$note['NomEtu']?> <?=$note['PrenomEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Note :</label>
            <div class="col-sm-8">
              <input class="form-control" name="note" value="<?=$note['Note']?>" placeholder="Veuillez utiliser un point si le nombre decimal" oninput="this.value=this.value.replace(/[^0-9.]/g,'')" maxlength="5" autofocus required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Date de l'examen :</label>
            <div class="col-sm-8">
              <input class="form-control" name="dateexam" value="<?=$note['DateExam']?>" readonly>
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-warning btn-lg bg-gradient-warning" value="Modifier la note">
              <a href="controle.php?codeexam=<?=$note['CodeExam']?>&codeniv=<?=$note['CodeNiveau']?>&codemen=<?=$note['CodeMention']?>" class="btn btn-secondary btn-lg bg-gradient-secondary">Annuler</a>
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