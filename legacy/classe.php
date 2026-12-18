<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="col-lg-9 text-dark mx-auto">
        <h3 class="text-center text-primary font-weight-bold mt-5 mb-0">CLASSE</h3>
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-sm" id="dataTable">
            <thead class="thead-dark">
              <tr>
                <th>Classe</th>
                <th>Mention</th>
                <th>Niveau</th>
                <th>Cycle</th>
                <th>Concernant</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT*FROM classe c JOIN mention m ON c.CodeMention=m.CodeMention JOIN niveau n ON c.CodeNiveau=n.CodeNiveau';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($classe=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td class="pt-4"><?=$classe['CodeNiveau']?> <?=$classe['CodeMention']?></td>
                <td class="pt-4"><?=$classe['NomMention']?></td>
                <td class="pt-4"><?=$classe['NomNiveau']?></td>
                <td class="pt-4"><?=$classe['NomCycle']?></td>
                <td class="text-center">
                  <div class="btn-group-vertical">
                    <div class="btn-group btn-group-sm">
                      <a href="etudiant.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>" class="btn btn-primary bg-gradient-primary"><i class="fas fa-fw fa-users"></i>&nbsp;Etudiant</a>
                      <a href="examen.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>" class="btn btn-warning bg-gradient-warning pr-3"><i class="fas fa-fw fa-edit"></i>&nbsp;Examen</a>
                    </div>
                    <div class="btn-group btn-group-sm">
                      <a href="matiere.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>" class="btn btn-warning bg-gradient-warning"><i class="fas fa-fw fa-list-alt"></i>&nbsp;Matiere</a>
                      <a href="resultat.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>" class="btn btn-primary bg-gradient-primary"><i class="fas fa-fw fa-tasks"></i>&nbsp;Resultat</a>
                    </div>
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