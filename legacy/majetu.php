<?php
  include'inclus/bd.php';
  $numetu=$_POST['numetu'];
  $nometu=$_POST['nometu'];
  $prenometu=$_POST['prenometu'];
  $datenaiss=$_POST['datenaiss'];
  $cinetu=$_POST['cinetu'];
  $sexeetu=$_POST['sexeetu'];
  $nationetu=$_POST['nationetu'];
  $teletu=$_POST['teletu'];
  $adresseetu=$_POST['adresseetu'];
  $niveauetu=$_POST['niveauetu'];
  $mentionetu=$_POST['mentionetu'];
  $query='UPDATE etudiant SET NomEtu="'.$nometu.'",PrenomEtu="'.$prenometu.'",DateNaiss="'.$datenaiss.'",CinEtu="'.$cinetu.'",SexeEtu="'.$sexeetu.'",NationEtu="'.$nationetu.'",TelEtu="'.$teletu.'",AdresseEtu="'.$adresseetu.'"WHERE NumEtu="'.$numetu.'"';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("Les informations sur l'etudiant '<?=$nometu?> <?=$prenometu?>' ont bien ete mises a jour.");
  window.location="etudiant.php?codeniv=<?=$niveauetu?>&codemen=<?=$mentionetu?>";
</script>