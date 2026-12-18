<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <h3 class="text-center text-warning font-weight-bold my-5">MODIFICATION DE MATIERE</h3>
      <div class="col-lg-6 text-dark mx-auto">
        <form action="majmat.php" method="post">
          <?php
            $query='SELECT*FROM matiere ma JOIN niveau n ON ma.CodeNiveau=n.CodeNiveau JOIN mention me ON ma.CodeMention=me.CodeMention WHERE CodeMatiere="'.$_GET['codemat'].'"';
            $result=mysqli_query($db,$query)or die(mysqli_error($db));
            while($matiere=mysqli_fetch_array($result)):
          ?>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Code de la matiere :</label>
            <div class="col-sm-8">
              <input class="form-control" name="codemat" value="<?=$matiere['CodeMatiere']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nom de la matiere :</label>
            <div class="col-sm-8">
              <input class="form-control" name="nommat" value="<?=$matiere['NomMatiere']?>" placeholder="Nom de la matiere" oninput="this.value=this.value.replace(/[^A-Za-z 0-9-']/g,'')" maxlength="50" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Coefficient :</label>
            <div class="col-sm-8">
              <input class="form-control" name="coeffmat" value="<?=$matiere['CoeffMatiere']?>" placeholder="Coefficient de la matiere" oninput="this.value=this.value.replace(/[^2-9]/g,'')" maxlength="1" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Niveau requis :</label>
            <div class="col-sm-8">
              <select class="form-control" name="niveaumat" required>
                <option selected hidden><?=$matiere['CodeNiveau']?></option>
                <?php
                  $query='SELECT*FROM niveau';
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
            <label class="col-sm-4 col-form-label">Mention requise :</label>
            <div class="col-sm-8">
              <select class="form-control" name="mentionmat" required>
                <option selected hidden><?=$matiere['CodeMention']?></option>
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
          <div class="row my-5">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="submit" class="btn btn-warning btn-lg bg-gradient-warning" value="Modifier la matiere">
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