<?php
  include'inclus/bd.php';
  $anneeuniv=$_POST['anneeuniv'];
  $niveauexam=$_POST['niveauexam'];
  $mentionexam=$_POST['mentionexam'];
  $matiereexam=$_POST['matiereexam'];
  $dateexam=$_POST['dateexam'];
  $query='INSERT INTO examen VALUES("'.$niveauexam.'-'.$mentionexam.'-'.$matiereexam.'_'.$anneeuniv.'","'.$niveauexam.'","'.$mentionexam.'","'.$matiereexam.'","'.$dateexam.'")';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("L'examen a bien ete confirme et enregistre.");
  window.location="examen.php?codeniv=<?=$niveauexam?>&codemen=<?=$mentionexam?>";
</script>