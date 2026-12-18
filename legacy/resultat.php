<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="col-lg-9 text-dark mx-auto">
        <a href="classe.php" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>Retour</a>
        <h3 class="text-center font-weight-bold mb-0">
          RESULTAT (<?=$_GET['codeniv']?> <?=$_GET['codemen']?>) &nbsp;
          <a href="resadmis.php?codeniv=<?=$_GET['codeniv']?>&codemen=<?=$_GET['codemen']?>" class="btn btn-success btn-sm bg-gradient-success"><i class="fas fa-check fa-fw"></i>&nbsp;Admis</a>
          <a href="resnonadmis.php?codeniv=<?=$_GET['codeniv']?>&codemen=<?=$_GET['codemen']?>" class="btn btn-danger btn-sm bg-gradient-danger"><i class="fas fa-times fa-fw"></i>&nbsp;Non-admis</a>
        </h3>
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-sm" id="dataTable">
            <thead class="thead-dark">
              <tr>
                <th>Classe</th>
                <th>No.</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Moyenne generale</th>
                <th>Detail</th>
                <th>Voir</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT et.CodeNiveau,et.CodeMention,et.NumEtu,et.NomEtu,et.PrenomEtu,COUNT(c.Note)AS NbControle,COUNT(ex.CodeExam)AS NbExamen,(SUM(m.CoeffMatiere*c.Note)/SUM(m.CoeffMatiere))AS MoyGen FROM etudiant et JOIN examen ex ON et.CodeNiveau=ex.CodeNiveau AND et.CodeMention=ex.CodeMention JOIN matiere m ON ex.CodeMatiere=m.CodeMatiere LEFT JOIN controle c ON et.NumEtu=c.NumEtu AND ex.CodeExam=c.CodeExam WHERE et.CodeNiveau="'.$_GET['codeniv'].'"AND et.CodeMention="'.$_GET['codemen'].'"GROUP BY NumEtu ORDER BY MoyGen DESC';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($controle=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td><?=$controle['CodeNiveau']?> <?=$controle['CodeMention']?></td>
                <td><?=$controle['NumEtu']?></td>
                <td><?=$controle['NomEtu']?></td>
                <td><?=$controle['PrenomEtu']?></td>
                <td class="text-center"><?=number_format($controle['MoyGen'],2)?></td>
                <?php
                  if($controle['NbControle']<$controle['NbExamen'])
                  {
                ?>
                    <td class="text-warning">Note incomplete (en rattrapage)</td>
                <?php
                  }
                  elseif($controle['MoyGen']<10)
                  {
                ?>
                    <td class="text-danger">Moyenne insuffisante</td>
                <?php
                  }
                  else
                  {
                ?>
                    <td></td>
                <?php
                  }
                ?>
                <td class="text-center"><a href="detailnote.php?numetu=<?=$controle['NumEtu']?>" class="btn btn-primary btn-sm bg-gradient-primary"><i class="fas fa-fw fa-list-alt"></i>Detail</a></td>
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