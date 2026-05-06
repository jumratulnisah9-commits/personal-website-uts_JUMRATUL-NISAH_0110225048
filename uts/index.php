<?php
ob_start();
session_start();
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Personal Website</title>

<link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/flatly/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
.btn-primary {
    background:#d63384 !important;
    border:none;
    color:white !important;
}

body {
    background: linear-gradient(160deg, #fce4ef 0%, #fdf0f5 50%, #ffffff 100%);
    min-height: 100vh;
}
</style>

</head>

<?php include "header.php"; ?>
<?php include "menu.php"; ?>

<div class="container-fluid px-4" style="flex:1;">

  <div class="row g-4 mt-1">

    <div class="col-md-3">
      <?php include "sidebar.php"; ?>
    </div>

    <div class="col-md-9">

      <div class="p-4 rounded-4 shadow-sm" style="background: rgba(255,255,255,0.85);">

        <?php
        $page = $_GET['page'] ?? 'home';

        switch($page){
          case 'about': include "about.php"; break;
          case 'contact': include "contact.php"; break;
          case 'login': include "login.php"; break;
          case 'level': include "level.php"; break;
          case 'studies': include "studies.php"; break;
          default: include "home.php"; break;
        }
        ?>

      </div>

    </div>

  </div>

</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>