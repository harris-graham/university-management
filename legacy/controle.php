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
        <a href="examen.php?codeniv=<?=$controle['CodeNiveau']?>&codemen=<?=$controle['CodeMention']?>" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>Retour</a>
        <h3 class="text-center font-weight-bold mb-0">NOTE DE CONTROLE</h3>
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
                <th>Note</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT ex.CodeExam,et.NumEtu,et.NomEtu,et.PrenomEtu,c.Note FROM etudiant et JOIN examen ex ON et.CodeNiveau=ex.CodeNiveau AND et.CodeMention=ex.CodeMention JOIN matiere m ON ex.CodeMatiere=m.CodeMatiere LEFT JOIN controle c ON et.NumEtu=c.NumEtu AND ex.CodeExam=c.CodeExam WHERE ex.CodeExam="'.$_GET['codeexam'].'"';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($controle=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td><?=$controle['NumEtu']?></td>
                <td><?=$controle['NomEtu']?></td>
                <td><?=$controle['PrenomEtu']?></td>
                <?php
                  $query1='SELECT ex.CodeExam,et.NumEtu,c.Note FROM etudiant et JOIN examen ex ON et.CodeNiveau=ex.CodeNiveau AND et.CodeMention=ex.CodeMention JOIN matiere m ON ex.CodeMatiere=m.CodeMatiere LEFT JOIN controle c ON et.NumEtu=c.NumEtu AND ex.CodeExam=c.CodeExam WHERE c.CodeExam="'.$controle['CodeExam'].'"AND c.NumEtu="'.$controle['NumEtu'].'"';
                  $result1=mysqli_query($db,$query1)or die(mysqli_error($db));
                  if($result1->num_rows==0)
                  {
                ?>
                    <td class="border border-warning"><?=$controle['Note']?></td>
                <?php
                  }
                  else
                  {
                ?>
                    <td><?=$controle['Note']?></td>
                <?php
                  }
                ?>
                <td class="text-center">
                  <div class="btn-group btn-group-sm">
                    <a href="ajoutnote.php?codeexam=<?=$controle['CodeExam']?>&numetu=<?=$controle['NumEtu']?>" class="btn btn-primary bg-gradient-primary"><i class="fas fa-fw fa-plus"></i></a>
                    <a href="modifnote.php?codeexam=<?=$controle['CodeExam']?>&numetu=<?=$controle['NumEtu']?>" class="btn btn-warning bg-gradient-warning"><i class="fas fa-fw fa-edit"></i></a>
                    <a href="suppnote.php?codeexam=<?=$controle['CodeExam']?>&numetu=<?=$controle['NumEtu']?>" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-trash"></i></a>
                  </div>
                </td>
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