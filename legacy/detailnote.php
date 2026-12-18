<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="col-lg-9 text-dark mx-auto">
        <?php
          $query='SELECT CodeNiveau,CodeMention,NumEtu,NomEtu,PrenomEtu FROM etudiant WHERE NumEtu="'.$_GET['numetu'].'"';
          $result=mysqli_query($db,$query)or die(mysqli_error($db));
          while($note=mysqli_fetch_assoc($result)):
        ?>
        <a href="resultat.php?codeniv=<?=$note['CodeNiveau']?>&codemen=<?=$note['CodeMention']?>" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>&nbsp;Retour</a>
        <h3 class="text-center font-weight-bold">NOTE</h3>
        <div class="col-lg-8 mx-auto">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Classe :</label>
            <div class="col-sm-9">
              <input class="form-control-plaintext text-dark font-weight-bold" value="<?=$note['CodeNiveau']?> <?=$note['CodeMention']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Numero :</label>
            <div class="col-sm-9">
              <input class="form-control-plaintext text-dark font-weight-bold" value="<?=$note['NumEtu']?>" readonly>
            </div>
          </div>
          <div class="form-group row mb-0">
            <label class="col-sm-3 col-form-label">Nom :</label>
            <div class="col-sm-9">
              <input class="form-control-plaintext text-dark font-weight-bold" value="<?=$note['NomEtu']?> <?=$note['PrenomEtu']?>" readonly>
            </div>
          </div>
        </div>
        <?php
          endwhile;
        ?>
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-sm" id="dataTable">
            <thead class="thead-dark">
              <tr>
                <th>Matiere</th>
                <th>Note</th>
                <th>Coeff</th>
                <th>Date d'examen</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT m.NomMatiere,c.Note,m.CoeffMatiere,ex.DateExam,ex.CodeExam,et.NumEtu FROM etudiant et JOIN examen ex ON et.CodeNiveau=ex.CodeNiveau AND et.CodeMention=ex.CodeMention JOIN matiere m ON ex.CodeMatiere=m.CodeMatiere LEFT JOIN controle c ON et.NumEtu=c.NumEtu AND ex.CodeExam=c.CodeExam WHERE et.NumEtu="'.$_GET['numetu'].'"';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($note=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td><?=$note['NomMatiere']?></td>
                <?php
                  $query1='SELECT ex.CodeExam,et.NumEtu,c.Note FROM etudiant et JOIN examen ex ON et.CodeNiveau=ex.CodeNiveau AND et.CodeMention=ex.CodeMention JOIN matiere m ON ex.CodeMatiere=m.CodeMatiere LEFT JOIN controle c ON et.NumEtu=c.NumEtu AND ex.CodeExam=c.CodeExam WHERE c.CodeExam="'.$note['CodeExam'].'"AND c.NumEtu="'.$note['NumEtu'].'"';
                  $result1=mysqli_query($db,$query1)or die(mysqli_error($db));
                  if($result1->num_rows==0)
                  {
                ?>
                    <td class="border border-warning"><?=$note['Note']?></td>
                <?php
                  }
                  else
                  {
                ?>
                    <td><?=$note['Note']?></td>
                <?php
                  }
                ?>
                <td><?=$note['CoeffMatiere']?></td>
                <td><?=$note['DateExam']?></td>
              </tr>
              <?php
                endwhile;
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>