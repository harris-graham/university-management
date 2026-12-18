<?php
  require('session.php');
  if(logged_in())
  {
?>
    <script>
      alert("Vous etes deja connecte en tant que <?=$_SESSION['RoleUtil']?>!");
      window.location='accueil.php';
    </script>
<?php
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion d'universite</title>
  <link rel="stylesheet" href="css/css/all.min.css">
  <link rel="stylesheet" href="css/sb-admin-2.min.css">
  <link rel="stylesheet" href="css/dataTables.bootstrap4.min.css">
</head>
<body>
<body class="bg-primary">
  <div class="col-lg-7 mx-auto my-5">
    <div class="card text-primary">
      <div class="row no-gutters">
        <div class="col-lg-6">
          <img src="" alt="EMIT">
        </div>
        <div class="col-lg-6">
          <div class="p-5">
            <div class="text-center mb-5">
              <h1 class="font-weight-bold display-4">EMIT</h1>
              <h3>Connexion</h3>
            </div>
            <form action="seconnecter.php" method="post" class="user">
              <div class="form-group">
                <input type="text" class="form-control form-control-user" name="nom" maxlength="15" placeholder="Utilisateur" required autofocus>
              </div>
              <div class="form-group">
                <input type="password" class="form-control form-control-user" name="mdp" maxlength="20" placeholder="Mot de passe" required>
              </div>
              <button type="submit" name="seconnecter" class="btn btn-primary btn-user btn-block">Se connecter</button>
            </form>
            <hr>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php
  include'inclus/modal.php';
?>