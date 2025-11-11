<?php
// ==========================================
// catalogue.php - Version structurée, CSS et images
// Compatible avec admin_produit
// ==========================================

// 1. Connexion à la base de données
require_once 'config.php';

// 2. Récupération des catégories
try {
    $stmtCat = $pdo->query("SELECT * FROM categories ORDER BY nom");
    $categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Erreur lors de la récupération des catégories : " . $e->getMessage());
}
?>

<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* === Styles internes pour le catalogue === */
       
        .categorie { margin: 2rem; }
        .categorie h2 { border-bottom: 2px solid #333; padding-bottom: 0.5rem; }
        .produits { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-top:1rem; }
        .produit { border: 1px solid #ccc; border-radius: 8px; padding: 1rem; text-align: center; transition: box-shadow 0.3s; }
        .produit:hover { box-shadow: 0 0 10px rgba(0,0,0,0.2); }
        .produit img { max-width: 100%; height: 200px; object-fit: cover; border-radius: 4px; }
        .produit h3 { font-size: 1.1rem; margin: 0.5rem 0; }
        .produit p { margin: 0.3rem 0; font-weight: bold; }
        header, footer { background: #222; color: #fff; padding: 1rem 0; text-align: center; }
        nav a { color: #fff; margin: 0 0.5rem; text-decoration: none; }
    </style>
</head>
<body>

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


<h1 style="text-align:center; margin-top:10rem;">Catalogue de Produits</h1>

<?php
foreach ($categories as $categorie) {
    echo "<section class='categorie'>";
    echo "<h2>" . htmlspecialchars($categorie['nom']) . "</h2>";

    // Produits de la catégorie
    $stmtProd = $pdo->prepare("SELECT * FROM produits WHERE categorie_id = :cat_id ORDER BY nom");
    $stmtProd->execute(['cat_id' => $categorie['id']]);
    $produits = $stmtProd->fetchAll(PDO::FETCH_ASSOC);

    if (count($produits) > 0) {
        echo "<div class='produits'>";
        foreach ($produits as $produit) {
            echo "<div class='produit'>";
            // Image produit
           if (!empty($produit['image_url']) && file_exists('uploads/' . $produit['image_url'])) {
              echo "<img src='uploads/" . htmlspecialchars($produit['image_url']) . "' alt='" . htmlspecialchars($produit['nom']) . "'>";
          } else {
              echo "<img src='uploads/default.png' alt='Produit sans image'>";
          }

            echo "<h3>" . htmlspecialchars($produit['nom']) . "</h3>";
            echo "<p>" . htmlspecialchars($produit['prix']) . " FAFC</p>";
            // Bouton "Acheter"
            echo "<form method='post' action='panier.php' style='margin-top:0.5rem;'>";
            echo "<input type='hidden' name='produit_id' value='" . htmlspecialchars($produit['id']) . "'>";
            echo "<button type='submit' style='padding:4px 8px; font-size:0.9rem;'>Acheter</button>";
            echo "</form>";

            echo "</div>";
            

        }
        echo "</div>";
    } else {
        echo "<p>Aucun produit dans cette catégorie.</p>";
    }

    echo "</section>";
}
?>



<footer>
    <p>&copy; <?php echo date("Y"); ?> MBOA OUTFIT — Tous droits réservés</p>
    <p>Suivez-nous : 
        <a href="#" aria-label="Instagram">Instagram</a> • 
        <a href="#" aria-label="Facebook">Facebook</a>
    </p>
</footer>

</body>
</html>
