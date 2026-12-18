<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="col-lg-9 text-dark mx-auto">
        <a href="classe.php" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>Retour</a>
        <h3 class="text-center font-weight-bold mb-0">
          EXAMEN (<?=$_GET['codeniv']?> <?=$_GET['codemen']?>)&nbsp;
          <a href="ajoutexam.php?codeniv=<?=$_GET['codeniv']?>&codemen=<?=$_GET['codemen']?>" class="btn btn-primary bg-gradient-primary"><i class="fas fa-fw fa-plus my-2"></i></a>
        </h3>
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-sm" id="dataTable">
            <thead class="thead-dark">
              <tr>
                <th>Code de l'examen</th>
                <th>Classe</th>
                <th>Nom de matiere</th>
                <th>Date d'examen</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT*FROM examen e JOIN matiere m ON e.CodeMatiere=m.CodeMatiere WHERE e.CodeNiveau="'.$_GET['codeniv'].'"AND e.CodeMention="'.$_GET['codemen'].'"';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($examen=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td class="pt-4"><?=$examen['CodeExam']?></td>
                <td class="pt-4"><?=$examen['CodeNiveau']?> <?=$examen['CodeMention']?></td>
                <td class="pt-4"><?=$examen['NomMatiere']?></td>
                <td class="pt-4"><?=$examen['DateExam']?></td>
                <td class="text-center">
                  <div class="btn-group-vertical">
                    <div class="btn-group btn-group-sm">
                      <a href="controle.php?codeexam=<?=$examen['CodeExam']?>" class="btn btn-primary bg-gradient-primary"><i class="fas fa-fw fa-edit"></i>Note</a>
                      <a href="contabs.php?codeexam=<?=$examen['CodeExam']?>" class="btn btn-dark"><i class="fas fa-fw fa-list-alt"></i>Absent</a>
                    </div>
                    <a href="modifexam.php?codeexam=<?=$examen['CodeExam']?>" class="btn btn-sm btn-warning bg-gradient-warning"><i class="fas fa-fw fa-edit"></i>Modifier la date</a>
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