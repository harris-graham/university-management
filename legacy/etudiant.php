<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="col-lg-9 text-dark mx-auto">
        <a href="classe.php" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>&nbsp;Retour</a>
        <h3 class="text-center font-weight-bold mb-0">ETUDIANT (<?=$_GET['codeniv']?> <?=$_GET['codemen']?>)</h3>
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-sm" id="dataTable">
            <thead class="thead-dark">
              <tr>
                <th>Numero</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Classe</th>
                <th>Date d'inscription</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT*FROM etudiant WHERE CodeNiveau="'.$_GET['codeniv'].'"AND CodeMention="'.$_GET['codemen'].'"';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($etudiant=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td class="pt-4"><?=$etudiant['NumEtu']?></td>
                <td class="pt-4"><?=$etudiant['NomEtu']?></td>
                <td class="pt-4"><?=$etudiant['PrenomEtu']?></td>
                <td class="pt-4"><?=$etudiant['CodeNiveau']?> <?=$etudiant['CodeMention']?></td>
                <td class="pt-4"><?=$etudiant['DateInscr']?> (<?=$etudiant['AnneeUniv']?>)</td>
                <td class="text-center">
                  <div class="btn-group btn-group-sm">
                    <a href="modifetu.php?numetu=<?=$etudiant['NumEtu']?>" class="btn btn-warning bg-gradient-warning rounded pt-2"><i class="fas fa-fw fa-edit"></i><br>Modifier</a>
                    <div class="btn-group-vertical btn-group-sm">
                      <a href="reinscription.php?numetu=<?=$etudiant['NumEtu']?>" class="btn btn-success bg-gradient-success">Reinscrire</a>
                      <a href="renvoietu.php?numetu=<?=$etudiant['NumEtu']?>" class="btn btn-danger bg-gradient-danger">Renvoyer</a>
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