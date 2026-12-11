<nav class="navbar navbar-expand-sm navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php"><b>Smoezenboek</b></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav">
        <li> <a href="index.php" class="nav-link <?php echo (!isset($_GET['pagina']) || $_GET['pagina'] == 'home') ? 'active' : ''; ?>">Menu</a>
        </li>
        <li> <a href="index.php?pagina=smoezen" class="nav-link <?php echo (isset($_GET['pagina']) && $_GET['pagina'] == 'smoezen') ? 'active' : ''; ?>">Smoezen</a>
        </li>
        <li> <a href="index.php?pagina=suggesties" class="nav-link <?php echo (isset($_GET['pagina']) && $_GET['pagina'] == 'suggesties') ? 'active' : ''; ?>">Suggesties</a>
        </li>
        <li>  <a href="index.php?pagina=disclaimer" class="nav-link <?php echo (isset($_GET['pagina']) && $_GET['pagina'] == 'disclaimer') ? 'active' : ''; ?>">Disclaimer</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
