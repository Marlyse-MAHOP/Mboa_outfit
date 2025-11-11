<?php
session_start();
?>

<header class="site-header">
  <div class="container header-inner">
    <div class="brand">
      <img src="WhatsApp Image 2025-11-02 à 11.06.01_67adc745.jpg" alt="MBOA OUTFIT" class="logo"/>
      <h1>MBOA OUTFIT</h1>
    </div>
    <nav class="nav">
      <a href="index.php">Accueil</a>
      <a href="catalogue.php">Catalogue</a>
      <a href="contact.php">Contact</a>
      <a href="panier.php">Panier</a>

  <?php if (isset($_SESSION['user'])): ?>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
      <a href="admin_dashboard.php">Dashboard </a>
    <?php endif; ?>
    <span>Bonjour, <?php echo htmlspecialchars($_SESSION['user']['prenom']); ?></span>
    <a href="logout.php">Se déconnecter</a>
  <?php else: ?>
    <a href="login.php">Se connecter</a>
    <a href="singin.php">S’inscrire</a>
  <?php endif; ?>
</nav>


  </div>
</header>
