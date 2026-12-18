<?php
  include'inclus/bd.php';
  $codemat=$_POST['codemat'];
  $nommat=$_POST['nommat'];
  $niveaumat=$_POST['niveaumat'];
  $mentionmat=$_POST['mentionmat'];
  $query='DELETE FROM matiere WHERE CodeMatiere="'.$codemat.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("La matiere '<?=$nommat?>' a ete supprime.");
  window.location="matiere.php?codeniv=<?=$niveaumat?>&codemen=<?=$mentionmat?>";
</script>