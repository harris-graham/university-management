<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <?php
        $query='SELECT*FROM examen e JOIN matiere m ON e.CodeMatiere=m.CodeMatiere WHERE CodeExam="'.$_GET['codeexam'].'"';
        $result=mysqli_query($db,$query)or die(mysqli_error($db));
        while($examen=mysqli_fetch_array($result)):
      ?>
      <h3 class="text-center text-warning font-weight-bold my-5">MODIFICATION D'EXAMEN (<?=$examen['CodeNiveau']?> <?=$examen['CodeMention']?>)</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="majexam.php" method="post">
          <input type="hidden" name="codeexam" value="<?=$examen['CodeExam']?>">
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Niveau requis :</label>
            <div class="col-sm-8">
              <input class="form-control" name="niveauexam" value="<?=$examen['CodeNiveau']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Mention requise :</label>
            <div class="col-sm-8">
              <input class="form-control" name="mentionexam" value="<?=$examen['CodeMention']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Matiere :</label>
            <div class="col-sm-8">
              <input class="form-control" value="<?=$examen['NomMatiere']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Date de l'examen :</label>
            <div class="col-sm-8">
              <input type="date" class="form-control" name="dateexam" value="<?=$examen['DateExam']?>" placeholder="Date de l'examen" autofocus required>
            </div>
          </div>
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-warning btn-lg bg-gradient-warning" value="Confirmer la nouvelle date">
              <a href="examen.php?codeniv=<?=$examen['CodeNiveau']?>&codemen=<?=$examen['CodeMention']?>" class="btn btn-secondary btn-lg">Annuler</a>
            </div>
          </div>
        </form>
      </div>
      <?php
        endwhile;
      ?>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>