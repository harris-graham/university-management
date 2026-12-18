<?php
  include'inclus/bd.php';
  $codeexam=$_POST['codeexam'];
  $niveauexam=$_POST['niveauexam'];
  $mentionexam=$_POST['mentionexam'];
  $dateexam=$_POST['dateexam'];
  $query='UPDATE examen SET DateExam="'.$dateexam.'"WHERE CodeExam="'.$codeexam.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("L'examen a bien ete confirme et enregistre.");
  window.location="examen.php?codeniv=<?=$niveauexam?>&codemen=<?=$mentionexam?>";
</script>