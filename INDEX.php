<?php
session_start();
require 'config.php';
?>


<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MBOA OUTFIT — Accueil</title>
  <link rel="stylesheet" href="./style.css" />
</head>
<body>
  <!-- HEADER -->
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
        <a href="panier.php" class="btn-cart">Panier <span id="cart-count"></span></a>
        <a href="login.php" class="btn-login">Login</a>
      </nav>

      <button class="nav-toggle" id="navToggle">☰</button>
    </div>
  </header>

  <!-- SECTION HERO -->
  <section class="hero">
    <img src="WhatsApp Image 2025-11-02 à 11.06.02_7e61db70.jpg" alt="Image accueil" class="hero-bg">
    <div class="hero-overlay">
      <h2>Bienvenue sur MBOA OUTFIT</h2>
      <p>Portez votre culture avec fierté et élégance</p>
      <a class="cta" href="catalogue.php">Découvrir la boutique</a>
      <a class="cta secondary" href="login.php">Sign in</a>

    </div>
  </section>

  <!-- PRODUITS PHARES -->
  <section class="featured container">
    <h3>Produits phares</h3>
    <div id="featured-grid" class="grid">
      <div class="product">
        <img src="Image/ensemble couple.jpeg" alt="Ensemble enfant">
        <h4>Ensemble enfant</h4>
        <p>30 000 FCFA</p>
        <button class="btn-add">Ajouter au panier</button>
      </div>
      <div class="product">
        <img src="Image/Wunderschönes Luxus-Goldzubehör und Perlen, die….jpeg" alt="Collier royal">
        <h4>Collier royal</h4>
        <p>10 000 FCFA</p>
        <button class="btn-add">Ajouter au panier</button>
      </div>
      <div class="product">
        <img src="Image/ombines timeless elegance with vibrant cultural….jpeg" alt="Chapeau elegant">
        <h4>Chapeau elegant</h4>
        <p>5000 FCFA</p>
        <button class="btn-add">Ajouter au panier</button>
      </div>
    </div>
  </section>

  <!-- À PROPOS -->
  <section class="about container">
    <h3>À propos de MBOA OUTFIT</h3>
    <p>MBOA OUTFIT connecte le talent et le savoir-faire des artisans camerounais à toutes les personnes qui s'intéressent à la culture vestimentaire traditionnelle. C’est un lieu de rencontre entre créativité et patrimoine.</p>
  </section>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container">
      <p>&copy; <span id="year"></span> MBOA OUTFIT — Tous droits réservés</p>
      <p>Suivez-nous : 
        <a href="#" aria-label="Instagram">Instagram</a> • 
        <a href="#" aria-label="Facebook">Facebook</a>
      </p>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
