<?php
  include'inclus/bd.php';
  $numetu=$_POST['numetu'];
  $nometu=$_POST['nometu'];
  $prenometu=$_POST['prenometu'];
  $niveauetu=$_POST['niveauetu'];
  $mentionetu=$_POST['mentionetu'];
  $query='DELETE FROM etudiant WHERE NumEtu="'.$numetu.'"AND CodeNiveau="'.$niveauetu.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("L'etudiant '<?=$nometu?> <?=$prenometu?>' a ete officiellement renvoye.");
  window.location="etudiant.php?codeniv=<?=$niveauetu?>&codemen=<?=$mentionetu?>";
</script>