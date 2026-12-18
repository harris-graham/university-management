<?php
  include'inclus/bd.php';
  $codeexam=$_POST['codeexam'];
  $numetu=$_POST['numetu'];
  $note=$_POST['note'];
  $niveau=$_POST['niveau'];
  $mention=$_POST['mention'];
  $query='UPDATE controle SET Note="'.$note.'"WHERE CodeExam="'.$codeexam.'"AND NumEtu="'.$numetu.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("La note de l'etudiant numero '<?=$numetu?>' a bien ete modifiee.");
  window.location="controle.php?codeexam=<?=$codeexam?>&codeniv=<?=$niveau?>&codemen=<?=$mention?>";
</script>