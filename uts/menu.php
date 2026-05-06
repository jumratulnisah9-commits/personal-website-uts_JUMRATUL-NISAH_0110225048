<?php $page = $_GET['page'] ?? 'home';
?>

<nav class="navbar navbar-expand-lg shadow-sm" style="background: white;">
  <div class="container-fluid">

    <a class="navbar-brand fw-bold" href="#" style="color:#d63384;">
      MyWeb
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">

      <ul class="navbar-nav me-auto">

        <li class="nav-item">
          <a class="nav-link <?= $page=='home'?'fw-bold text-primary':'' ?>" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $page=='about'?'fw-bold text-primary':'' ?>" href="?page=about">About</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $page=='contact'?'fw-bold text-primary':'' ?>" href="?page=contact">Contact</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= ($page=='level'||$page=='studies')?'fw-bold text-primary':'' ?>" data-bs-toggle="dropdown">
            Studies
          </a>

          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?page=level">Level</a></li>
            <li><a class="dropdown-item" href="?page=studies">Studies</a></li>
          </ul>
        </li>

      </ul>

      <ul class="navbar-nav">
        <?php if(isset($_SESSION['user'])): ?>
  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
      <?= $_SESSION['user']['nama']; ?> 
      <span class="badge" style="background:#d63384;"><?= $_SESSION['user']['role']; ?></span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
    </ul>
  </li>
<?php else: ?>
  <li class="nav-item">
    <a class="btn btn-sm text-white" style="background:#d63384;" href="?page=login">
      Login
    </a>
  </li>
<?php endif; ?>
      </ul>

    </div>
  </div>
</nav>