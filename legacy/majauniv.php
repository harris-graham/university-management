<?php
  include'inclus/bd.php';
  $anneeuniv=$_POST['anneeuniv'];
  $query='INSERT INTO anneeuniv VALUES("'.$anneeuniv.'")';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("L'annee universitaire a ete renouvelee.");
  window.location="accueil.php";
</script>