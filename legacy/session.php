<?php
  session_start();
  function logged_in()
  {
    return isset($_SESSION['IdUGU']);
  }
  function confirm_logged_in()
  {
    if(!logged_in())
    {
?>
      <script>
        window.location="connexion.php";
      </script>
<?php
    }
  }
?>