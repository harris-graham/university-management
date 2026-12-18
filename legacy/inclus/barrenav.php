<?php
  include'inclus/bd.php';
  require('session.php');
  confirm_logged_in();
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
  <nav class="navbar sticky-top navbar-expand-lg topbar navbar-dark bg-primary" style="padding-left:240px">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-clipboard-list"></i>&nbsp;Inscription
          </a>
          <div class="dropdown-menu dropright text-center pb-0" aria-labelledby="navbarDropdown">
            <a class="dropdown-item text-light h6 bg-primary pl-3" href="inscription.php">Nouvel inscription</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item text-light h6 bg-primary" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Reinscription</a>
            <div class="dropdown-menu pb-0" aria-labelledby="navbarDropdown">
              <?php
                $query="SELECT*FROM classe";
                $result=mysqli_query($db,$query)or die(mysqli_error($db));
                while($classe=mysqli_fetch_assoc($result)):
              ?>
              <a class="dropdown-item text-light text-center h6 bg-primary" href="etudiant.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>"><?=$classe['CodeNiveau']?> <?=$classe['CodeMention']?></a>
              <?php
                endwhile;
              ?>
            </div>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-users"></i>&nbsp;Etudiant
          </a>
          <div class="dropdown-menu pb-0" aria-labelledby="navbarDropdown">
            <?php
              $query="SELECT*FROM classe";
              $result=mysqli_query($db,$query)or die(mysqli_error($db));
              while($classe=mysqli_fetch_assoc($result)):
            ?>
            <a class="dropdown-item text-light text-center h6 bg-primary" href="etudiant.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>"><?=$classe['CodeNiveau']?> <?=$classe['CodeMention']?></a>
            <?php
              endwhile;
            ?>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-list-alt"></i>&nbsp;Matiere
          </a>
          <div class="dropdown-menu pb-0" aria-labelledby="navbarDropdown">
            <?php
              $query="SELECT*FROM classe";
              $result=mysqli_query($db,$query)or die(mysqli_error($db));
              while($classe=mysqli_fetch_assoc($result)):
            ?>
            <a class="dropdown-item text-light h6 bg-primary" href="matiere.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>"><?=$classe['CodeNiveau']?> <?=$classe['CodeMention']?></a>
            <?php
              endwhile;
            ?>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-edit"></i>&nbsp;Examen
          </a>
          <div class="dropdown-menu pb-0" aria-labelledby="navbarDropdown">
            <?php
              $query="SELECT*FROM classe";
              $result=mysqli_query($db,$query)or die(mysqli_error($db));
              while($classe=mysqli_fetch_assoc($result)):
            ?>
            <a class="dropdown-item text-light h6 bg-primary" href="examen.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>"><?=$classe['CodeNiveau']?> <?=$classe['CodeMention']?></a>
            <?php
              endwhile;
            ?>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-tasks"></i>&nbsp;Resultat
          </a>
          <div class="dropdown-menu pb-0" aria-labelledby="navbarDropdown">
            <?php
              $query="SELECT*FROM classe";
              $result=mysqli_query($db,$query)or die(mysqli_error($db));
              while($classe=mysqli_fetch_assoc($result)):
            ?>
            <a class="dropdown-item text-light h6 bg-primary" href="resultat.php?codeniv=<?=$classe['CodeNiveau']?>&codemen=<?=$classe['CodeMention']?>"><?=$classe['CodeNiveau']?> <?=$classe['CodeMention']?></a>
            <?php
              endwhile;
            ?>
          </div>
        </li>
      </ul>
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <div class="nav-link h4 mr-5">
            <span class="text-light">Annee universitaire :&nbsp;</span>
            <?php
              $query='SELECT*FROM anneeuniv ORDER BY AnneeUniv DESC LIMIT 1';
              $result=mysqli_query($db,$query)or die(mysqli_error($db));
              while($anneeuniv=mysqli_fetch_array($result)):
            ?>
            <a href="#" class="text-light font-weight-bold text-decoration-none" data-toggle="modal" data-target="#anneeuniv"><?=$anneeuniv['AnneeUniv']?></a>
            <?php
              endwhile;
            ?>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-user"></i>&nbsp;Compte
          </a>
          <div class="dropdown-menu dropdown-menu-right pb-0" aria-labelledby="navbarDropdown">
            <a href="#" class="dropdown-item text-light h6 bg-primary" data-toggle="modal" data-target="#compte"><i class="fas fa-fw fa-sm fa-user"></i>&nbsp;Profil</a>
            <a href="#" class="dropdown-item text-light h6 bg-primary" data-toggle="modal" data-target="#modifiercompte"><i class="fas fa-fw fa-sm fa-cogs"></i>&nbsp;Modifier</a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item text-light h6 bg-primary" data-toggle="modal" data-target="#deconnexion"><i class="fas fa-fw fa-sm fa-sign-out-alt"></i>&nbsp;Se deconnecter</a>
          </div>
        </li>
      </ul>
    </div>
  </nav>
  <div class="row no-gutters">
    <div class="col-lg-1">
      <ul class="navbar-nav fixed-top sidebar sidebar-dark bg-primary">
        <div class="sidebar-brand-text display-4 text-light font-weight-bold mx-auto">EMIT</div>
        <hr class="sidebar-divider">
        <li class="nav-item">
          <a class="nav-link text-center" href="accueil.php">
            <i class="fas fa-fw fa-home"></i><h5>Accueil</h5>
          </a>
        </li><br>
        <hr class="sidebar-divider">
        <div class="sidebar-heading text-light text-center">
          <h5>Niveau</h5>
        </div>
        <hr class="sidebar-divider">
        <?php
          $query="SELECT*FROM niveau";
          $result=mysqli_query($db,$query)or die(mysqli_error($db));
          while($niveau=mysqli_fetch_assoc($result)):
        ?>
        <li class="nav-item dropdown dropright no-arrow">
          <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <h4 class="text-center"><i class="fas fa-fw fa-users"></i>&nbsp;<?=$niveau['CodeNiveau']?></h4>
          </a>
          <hr class="sidebar-divider">
          <div class="dropdown-menu pb-0" aria-labelledby="navbarDropdown">
            <?php
              $query1="SELECT*FROM mention";
              $result1=mysqli_query($db,$query1)or die(mysqli_error($db));
              while($mention=mysqli_fetch_assoc($result1)):
            ?>
            <a class="dropdown-item text-light bg-primary h5" href="etudiant.php?codeniv=<?=$niveau['CodeNiveau']?>&codemen=<?=$mention['CodeMention']?>"><?=$mention['CodeMention']?></a>
            <?php
              endwhile;
            ?>
          </div>
        </li>
        <?php
          endwhile;
        ?>
      </ul>
    </div>
    <div class="modal fade" id="anneeuniv" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Changer l'annee universitaire</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="majauniv.php" method="post">
            <div class="modal-body">
              <div class="form-group row">
                <label class="col-sm-6 col-form-label">Nouvelle annee universitaire :</label>
                <div class="col-sm-6">
                  <input class="form-control" name="anneeuniv" placeholder="Entrer l'annee universitaire" oninput="this.value=this.value.replace(/[^0-9-]/g,'')" maxlength="9" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-warning"><i class="fas fa-fw fa-check"></i>&nbsp;Confirmer</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>&nbsp;Annuler</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-11" style="padding-left:92px">