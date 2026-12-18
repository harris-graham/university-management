<?php
  include'inclus/bd.php';
  require('session.php');
  if(isset($_POST['seconnecter']))
  {
    $nom=trim($_POST['nom']);
    $mdp=trim($_POST['mdp']);
    $query='SELECT IdUGU,NomCGU,MdpCGU,RoleUGU,AbrRole FROM utilisateur WHERE NomCGU="'.$nom.'"AND MdpCGU="'.$mdp.'"';
    $result=$db->query($query);
    if($result)
    {
      if($result->num_rows>0)
      {
        $found_user=mysqli_fetch_array($result);
        $_SESSION['IdUGU']=$found_user['IdUGU'];
        $_SESSION['NomCGU']=$found_user['NomCGU'];
        $_SESSION['MdpCGU']=$found_user['MdpCGU'];
        $_SESSION['RoleUGU']=$found_user['RoleUGU'];
        $_SESSION['AbrRole']=$found_user['AbrRole'];
        if($_SESSION['AbrRole']=='CSCO')
        {
?>
          <script>
            alert("Bienvenue! Vous etes maintenant connecte en tant que <?=$_SESSION['RoleUGU']?>.");
            window.location="accueil.php";
          </script>
<?php
        }
        elseif($_SESSION['AbrRole']=='RM')
        {
?>
          <script>
            alert("Bienvenue! Vous etes maintenant connecte en tant que <?=$_SESSION['RoleUGU']?>.");
            window.location="accueil.php";
          </script>
<?php
        }
        elseif($_SESSION['AbrRole']=='SCR')
        {
?>
          <script>
            alert("Bienvenue! Vous etes maintenant connecte en tant que <?=$_SESSION['RoleUGU']?>.");
            window.location="accueil.php";
          </script>
<?php
        }
      }
      else
      {
?>
        <script>
          alert("Compte inconnu! Veuillez contacter l'Administrateur.");
          window.location='connexion.php';
        </script>
<?php
      }
    }
    else
    {
      echo "Error : ".$sql."<br>".$con->error;
    }
  }
  $db->close();
?>