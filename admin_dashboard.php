<?php
// admin_dashboard.php
session_start();
require 'config.php';

// sécurité : accès réservé aux admins
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$adminName = htmlspecialchars($_SESSION['user']['prenom'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard — MBOA OUTFIT</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* ----- Mise en page générale ----- */
    
  </style>
</head>
<body>
  <?php include 'header.php'; ?>

  <div class="admin-wrap">
    <aside class="admin-nav">
      <h2>Admin</h2>
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="admin_produits.php">Produits</a>
      <a href="admin_utilisateurs.php">Utilisateurs</a>
      <a href="admin_commandes.php">Commandes</a>
      <a href="index.php">Retour au site</a>
    </aside>

    <main class="admin-main">
      <div class="admin-hero">
        <h1>Bienvenue, <?php echo $adminName; ?></h1>
        <p>Gérez votre boutique et suivez les performances ici.</p>
      </div>

      <div class="card">
        <h3>Récapitulatif rapide</h3>
        <p>Produits : <strong>--</strong></p>
        <p>Utilisateurs : <strong>--</strong></p>
        <p>Commandes : <strong>--</strong></p>
      </div>

      <div class="card">
        <h3>Actions rapides</h3>
        <a href="admin_produits.php" class="action-link">Ajouter un produit</a>
        <a href="admin_utilisateurs.php" class="action-link">Voir les utilisateurs</a>
      </div>
    </main>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
