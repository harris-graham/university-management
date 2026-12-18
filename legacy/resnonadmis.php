<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="col-lg-9 text-dark mx-auto">
        <a href="resultat.php?codeniv=<?=$_GET['codeniv']?>&codemen=<?=$_GET['codemen']?>" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>Retour</a>
        <h3 class="text-center text-danger font-weight-bold mb-0">NON-ADMIS (<?=$_GET['codeniv']?> <?=$_GET['codemen']?>)</h3>
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-sm" id="dataTable">
            <thead class="thead-dark">
              <tr>
                <th>Classe</th>
                <th>No.</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Statut</th>
                <th>Detail</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT et.CodeNiveau,et.CodeMention,et.NumEtu,et.NomEtu,et.PrenomEtu,COUNT(c.Note)AS NbControle,COUNT(ex.CodeExam)AS NbExamen,(SUM(m.CoeffMatiere*c.Note)/SUM(m.CoeffMatiere))AS MoyGen FROM etudiant et JOIN examen ex ON et.CodeNiveau=ex.CodeNiveau AND et.CodeMention=ex.CodeMention JOIN matiere m ON ex.CodeMatiere=m.CodeMatiere LEFT JOIN controle c ON et.NumEtu=c.NumEtu AND ex.CodeExam=c.CodeExam WHERE et.CodeNiveau="'.$_GET['codeniv'].'"AND et.CodeMention="'.$_GET['codemen'].'" GROUP BY NumEtu HAVING COUNT(c.Note)<COUNT(ex.CodeExam) OR (SUM(m.CoeffMatiere*c.Note)/SUM(m.CoeffMatiere))<10';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($controle=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td><?=$controle['CodeNiveau']?> <?=$controle['CodeMention']?></td>
                <td><?=$controle['NumEtu']?></td>
                <td><?=$controle['NomEtu']?></td>
                <td><?=$controle['PrenomEtu']?></td>
                <td class="text-danger text-center">Non-admis</td>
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
                ?>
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