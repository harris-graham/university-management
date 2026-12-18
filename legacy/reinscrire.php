<?php
  include'inclus/bd.php';
  $numetu=$_POST['numetu'];
  $nometu=$_POST['nometu'];
  $prenometu=$_POST['prenometu'];
  $dateinscr=$_POST['dateinscr'];
  $anneeuniv=$_POST['anneeuniv'];
  $niveauetu=$_POST['niveauetu'];
  $mentionetu=$_POST['mentionetu'];
  $query='UPDATE etudiant SET DateInscr="'.$dateinscr.'",AnneeUniv="'.$anneeuniv.'",CodeNiveau="'.$niveauetu.'"WHERE NumEtu="'.$numetu.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("La reinscription de l'etudiant '<?=$nometu?> <?=$prenometu?>' est reussi!");
  window.location="etudiant.php?codeniv=<?=$_GET['codeniv']?>&codemen=<?=$_GET['codemen']?>";
</script>