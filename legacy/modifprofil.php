<?php
  include'inclus/bd.php';
  $idutil=$_POST['idutil'];
  $nomcompte=$_POST['nomcompte'];
  $mdpcompte=$_POST['mdpcompte'];
  $query='UPDATE utilisateur SET NomCompte="'.$nomcompte.'",MdpCompte="'.$mdpcompte.'" WHERE IdUtil="'.$idutil.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("Compte mis a jour avec succes!");
  window.location="accueil.php";
</script>