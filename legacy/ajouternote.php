<?php
  include'inclus/bd.php';
  $codeexam=$_POST['codeexam'];
  $numetu=$_POST['numetu'];
  $note=$_POST['note'];
  $dateexam=$_POST['dateexam'];
  $niveau=$_POST['niveau'];
  $mention=$_POST['mention'];
  $query='SELECT*FROM controle c JOIN examen e ON c.CodeExam=e.CodeExam WHERE c.CodeExam="'.$codeexam.'"AND c.NumEtu="'.$numetu.'"AND e.DateExam="'.$dateexam.'"';
  $result=$db->query($query)or die(mysqli_error($db));
  if($result->num_rows>0)
  {
?>
    <script>
      alert("L'etudiant numero '<?=$numetu?>' a deja une note.");
      window.location="controle.php?codeexam=<?=$codeexam?>&codeniv=<?=$niveau?>&codemen=<?=$mention?>";
    </script>
<?php
  }
  else
  {
    $query1='INSERT INTO controle VALUES("'.$codeexam.'","'.$numetu.'","'.$note.'")';
    mysqli_query($db,$query1)or die(mysqli_error($db));
?>
    <script>
      alert("La note de l'etudiant numero '<?=$numetu?>' a bien ete enregistree.");
      window.location="controle.php?codeexam=<?=$codeexam?>&codeniv=<?=$niveau?>&codemen=<?=$mention?>";
    </script>
<?php
  }
?>