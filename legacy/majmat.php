<?php
  include'inclus/bd.php';
  $codemat=$_POST['codemat'];
  $nommat=$_POST['nommat'];
  $coeffmat=$_POST['coeffmat'];
  $niveaumat=$_POST['niveaumat'];
  $mentionmat=$_POST['mentionmat'];
  $query='UPDATE matiere SET NomMatiere="'.$nommat.'",CoeffMatiere="'.$coeffmat.'",CodeNiveau="'.$niveaumat.'",CodeMention="'.$mentionmat.'"WHERE CodeMatiere="'.$codemat.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("La matiere '<?=$nommat?>' a bien ete modifiee.");
  window.location="matiere.php?codeniv=<?=$niveaumat?>&codemen=<?=$mentionmat?>";
</script>