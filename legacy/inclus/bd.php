<?php
  $db=mysqli_connect('localhost','root','')or die('Impossible de se connecter! Verifiez vos configurations de connection.');
  mysqli_select_db($db,'gestion_universite')or die(mysqli_error($db));
?>