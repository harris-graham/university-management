<?php
  include'inclus/barrenav.php';
?>
  <div class="d-flex bd-highlight">
    <div class="flex-fill bd-highlight">
      <div class="row">
        <?php
          $query='SELECT c.CodeNiveau,c.CodeMention,COUNT(e.NumEtu)AS NbEtu FROM classe c LEFT JOIN etudiant e ON c.CodeNiveau=e.CodeNiveau AND c.CodeMention=e.CodeMention GROUP BY c.CodeNiveau,c.CodeMention';
          $result=mysqli_query($db,$query)or die(mysqli_error($db));
          while($classe=mysqli_fetch_assoc($result)):
        ?>
        <div class="card border-left-primary p-4 mx-auto my-3" style="width:26%;">
          <a href="etudiant.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>" class="text-decoration-none mx-auto">
            <div class="h1 font-weight-bold text-primary"><?=$classe['CodeNiveau']?> <?=$classe['CodeMention']?></div>
          </a>
          <div class="font-weight-bold text-dark mx-auto">Nombre d'etudiants : <?=$classe['NbEtu']?></div>
        </div>
        <?php
          endwhile;
        ?>
      </div>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>