<?php
  include'inclus/bd.php';
  $nometu=$_POST['nometu'];
  $prenometu=$_POST['prenometu'];
  $datenaiss=$_POST['datenaiss'];
  $cinetu=$_POST['cinetu'];
  $sexeetu=$_POST['sexeetu'];
  $nationetu=$_POST['nationetu'];
  $teletu=$_POST['teletu'];
  $adresseetu=$_POST['adresseetu'];
  $dateinscr=$_POST['dateinscr'];
  $anneeuniv=$_POST['anneeuniv'];
  $niveauetu=$_POST['niveauetu'];
  $mentionetu=$_POST['mentionetu'];
  $query='INSERT INTO etudiant(NomEtu,PrenomEtu,DateNaiss,CinEtu,SexeEtu,NationEtu,TelEtu,AdresseEtu,DateInscr,AnneeUniv,CodeNiveau,CodeMention)VALUES("'.$nometu.'","'.$prenometu.'","'.$datenaiss.'","'.$cinetu.'","'.$sexeetu.'","'.$nationetu.'","'.$teletu.'","'.$adresseetu.'","'.$dateinscr.'","'.$anneeuniv.'","'.$niveauetu.'","'.$mentionetu.'")';
  mysqli_query($db,$query)or die(mysqli_error($db));
?>
<script>
  alert("L'inscription de l'etudiant '<?=$nometu?> <?=$prenometu?>' est reussi!");
  window.location="inscription.php";
</script>