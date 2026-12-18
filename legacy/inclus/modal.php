    </div>
  </div>
  <div class="modal fade" id="compte" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Proprietaire du compte</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group row text-left text-primary">
            <input type="text" class="form-control-plaintext text-center h2" value="<?=$_SESSION['RoleUGU']?>" readonly>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal"><i class="fas fa-fw fa-check"></i>&nbsp;OK</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="modifiercompte" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modifier le compte</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="modifprofil.php" method="post">
            <input type="hidden" name="idutil" value="<?=$_SESSION['IdUtil']?>">
            <div class="form-group row text-left text-info">
              <div class="col-sm-4">Nom du compte :</div>
              <div class="col-sm-8">
                <input class="form-control" name="nomcompte" maxlength="15" placeholder="Nom du compte" value="<?=$_SESSION['NomCGU']?>" required>
              </div>
            </div>
            <div class="form-group row text-left text-info">
              <div class="col-sm-4">Mot de passe :</div>
              <div class="col-sm-8">
                <input type="password" class="form-control" name="mdpcompte" maxlength="20" placeholder="Mot de passe" value="<?=$_SESSION['MdpCGU']?>" required>
              </div>
            </div>
            <div class="form-group row text-left text-info">
              <div class="col-sm-4">Role :</div>
              <div class="col-sm-8">
                <input class="form-control" value="<?=$_SESSION['RoleUGU']?>" readonly>
              </div>
            </div>
        </div>
        <hr>
        <div class="modal-footer">
          <button type="submit" class="btn btn-warning"><i class="fas fa-fw fa-check"></i>&nbsp;Sauvegarder</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>&nbsp;Fermer</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="deconnexion" tabindex="-1" role="dialog" aria-labelledby="Deconnexion" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deconnexion">Deconnexion</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">Voulez vous vraiment vous deconnecter ?</div>
        <div class="modal-footer">
          <a href="sedeconnecter.php" class="btn btn-primary"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp;Oui</a>
          <button class="btn btn-secondary" type="button" data-dismiss="modal"><i class="fas fa-fw fa-share fa-flip-horizontal"></i>&nbsp;Annuler</button>
        </div>
      </div>
    </div>
  </div>
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/jquery.dataTables.min.js"></script>
  <script src="js/dataTables.bootstrap4.min.js"></script>
  <script src="js/datatables-demo.js"></script>
</body>
</html>