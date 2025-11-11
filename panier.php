<!DOCTYPE html>

<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panier</title>
<link rel="stylesheet" href="style.css">
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background: #f2f2f2;
    
    min-height: 100vh;
   
  }
  .cart-container {
    background: #fff;
    padding: 2rem;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 12px;
    max-width: 900px;
    width: 90%;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
  }
  h1 { text-align: center; margin-bottom: 1rem; }
  .cart-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    border-bottom: 1px solid #ddd;
    padding-bottom: 1rem;
  }
  .cart-item img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
  }
  .cart-item div h4 {
    margin: 0 0 0.5rem 0;
  }
  .cart-item div p { margin: 0.25rem 0; }
  .cart-item div input.qty {
    width: 60px;
    padding: 0.25rem;
    margin-left: 0.5rem;
  }
  .cart-item div button {
    background: #ff4d4d;
    color: #fff;
    border: none;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 0.5rem;
  }
  .cart-item div button:hover {
    background: #e60000;
  }
  .totals {
    text-align: right;
    margin-top: 1rem;
  }
  .totals p { margin: 0.25rem 0; font-weight: bold; }
  #checkoutBtn {
    display: block;
    margin-top: 1rem;
    padding: 0.6rem 1.2rem;
    font-size: 1rem;
    background: #8d4d23ff;
    color: #111;
    border: none;
    border-radius: 8px;
    cursor: pointer;
  }
  #checkoutBtn:hover {
    background: #8d4d23ff;
  }
  #checkoutResult {
    text-align: center;
    margin-top: 1rem;
    font-weight: bold;
    color: #333;
  }
  @media(max-width:600px){
    .cart-item { flex-direction: column; align-items: center; }
    .cart-item img { width: 80px; height: 80px; }
    .cart-item div { text-align: center; }
  }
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
</header>

<div class="cart-container">
  <h1>Votre Panier</h1>
  <div id="cartItems"></div>
  <div class="totals">
    <p>Sous-total : <span id="subtotal">0</span> XAF</p>
    <p>Frais de livraison : <span id="shipping">0</span> XAF</p>
    <p>Total : <span id="total">0</span> XAF</p>
    <button id="checkoutBtn">Passer la commande</button>
    <p id="checkoutResult"></p>
  </div>
</div>

 <footer>
    <p>&copy; 2025 MBOA OUTFIT — Tous droits réservés</p>
  </footer>

<script src="panier.js"></script> <!-- ton JS de panier ici -->

</body>
</html>
