<?php
  include'inclus/bd.php';
  $codeexam=$_POST['codeexam'];
  $numetu=$_POST['numetu'];
  $niveau=$_POST['niveau'];
  $mention=$_POST['mention'];
  $query='DELETE FROM controle WHERE CodeExam="'.$codeexam.'"AND NumEtu="'.$numetu.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("La note de l'etudiant numero '<?=$numetu?>' a bien ete supprimee.");
  window.location="controle.php?codeexam=<?=$codeexam?>&codeniv=<?=$niveau?>&codemen=<?=$mention?>";
</script>