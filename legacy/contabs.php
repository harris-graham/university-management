<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="col-lg-9 text-dark mx-auto">
        <?php
          $query='SELECT e.CodeNiveau,e.CodeMention,m.NomMatiere,e.DateExam FROM examen e JOIN matiere m ON e.CodeMatiere=m.CodeMatiere WHERE e.CodeExam="'.$_GET['codeexam'].'"';
          $result=mysqli_query($db,$query)or die(mysqli_error($db));
          while($controle=mysqli_fetch_assoc($result)):
        ?>
        <a href="examen.php?codeniv=<?=$controle['CodeNiveau']?>&codemen=<?=$controle['CodeMention']?>" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>&nbsp;Retour</a>
        <h3 class="text-center font-weight-bold mb-0">LISTE D'ABSENT AU CONTROLE</h3>
        <div class="col-lg-8 mx-auto">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Classe :</label>
            <div class="col-sm-9">
              <input class="form-control-plaintext text-dark font-weight-bold" value="<?=$controle['CodeNiveau']?> <?=$controle['CodeMention']?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Matiere :</label>
            <div class="col-sm-9">
              <input class="form-control-plaintext text-dark font-weight-bold" value="<?=$controle['NomMatiere']?>" readonly>
            </div>
          </div>
          <div class="form-group row mb-0">
            <label class="col-sm-3 col-form-label">Date d'examen :</label>
            <div class="col-sm-9">
              <input class="form-control-plaintext text-dark font-weight-bold" value="<?=$controle['DateExam']?>" readonly>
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
                <th>Numero</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th class="text-warning">Note</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT ex.CodeNiveau,ex.CodeMention,m.NomMatiere,et.NumEtu,et.NomEtu,et.PrenomEtu,c.Note,ex.DateExam FROM etudiant et JOIN examen ex ON et.CodeNiveau=ex.CodeNiveau AND et.CodeMention=ex.CodeMention JOIN matiere m ON ex.CodeMatiere=m.CodeMatiere LEFT JOIN controle c ON et.NumEtu=c.NumEtu AND ex.CodeExam=c.CodeExam WHERE c.Note IS NULL AND ex.CodeExam="'.$_GET['codeexam'].'"';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($controle=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td><?=$controle['NumEtu']?></td>
                <td><?=$controle['NomEtu']?></td>
                <td><?=$controle['PrenomEtu']?></td>
                <td class="border border-warning"><?=$controle['Note']?></td>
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