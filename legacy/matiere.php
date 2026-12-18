<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="col-lg-9 text-dark mx-auto">
        <a href="classe.php" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>Retour</a>
        <h3 class="text-center font-weight-bold mb-0">
          MATIERE (<?=$_GET['codeniv']?> <?=$_GET['codemen']?>)&nbsp;
          <a href="ajoutmat.php?codeniv=<?=$_GET['codeniv']?>&codemen=<?=$_GET['codemen']?>" class="btn btn-primary bg-gradient-primary"><i class="fas fa-fw fa-plus my-2"></i></a>
        </h3>
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-sm" id="dataTable">
            <thead class="thead-dark">
              <tr>
                <th>Code de la matiere</th>
                <th>Nom de la matiere</th>
                <th>Coefficient</th>
                <th>Niveau requis</th>
                <th>Mention requise</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $query='SELECT*FROM matiere WHERE CodeNiveau="'.$_GET['codeniv'].'"AND CodeMention="'.$_GET['codemen'].'"';
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($matiere=mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td><?=$matiere['CodeMatiere']?></td>
                <td><?=$matiere['NomMatiere']?></td>
                <td><?=$matiere['CoeffMatiere']?></td>
                <td><?=$matiere['CodeNiveau']?></td>
                <td><?=$matiere['CodeMention']?></td>
                <td class="text-center">
                  <div class="btn-group btn-group-sm">
                    <a href="modifmat.php?codemat=<?=$matiere['CodeMatiere']?>" class="btn btn-warning bg-gradient-warning"><i class="fas fa-fw fa-edit"></i></a>
                    <a href="suppmat.php?codemat=<?=$matiere['CodeMatiere']?>" class="btn btn-danger bg-gradient-danger"><i class="fas fa-fw fa-trash"></i></a>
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