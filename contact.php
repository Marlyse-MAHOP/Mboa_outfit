<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MBOA OUTFIT — Contact</title>
  <link rel="stylesheet" href="style.css" />
  <style>
   
    .site-header {
      background: #111;
      color: #fff;
      padding: 1rem 0;
    }

    .header-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 90%;
      max-width: 1100px;
      margin: 0 auto;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .brand .logo {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
    }

    .nav a {
      color: #fff;
      margin-left: 15px;
      text-decoration: none;
      font-weight: 500;
    }

    .nav a:hover {
      text-decoration: underline;
    }

    .contact-page {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 50px 20px;
    }

    .contact-page h2 {
      margin-top:100px;
      
      font-size: 2rem;
      color: #8d4d23ff;
    }

    .contact-page p {
      max-width: 600px;
      margin-bottom: 30px;
      color: #555;
    }

    .contact-form {
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 450px;
      text-align: left;
    }

    .contact-form label {
      display: block;
      margin-bottom: 15px;
      font-weight: 600;
    }

    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-family: inherit;
      font-size: 1rem;
    }

    .contact-form button {
      display: block;
      width: 100%;
      padding: 12px;
      background: #8d4d23ff;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s;
    }

    .contact-form button:hover {
      background: #333;
    }

    #contactResult {
      margin-top: 20px;
      color: green;
      font-weight: 500;
    }

    footer {
      text-align: center;
      background: #111;
      color: #fff;
      padding: 15px 0;
      margin-top: 50px;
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
    </div>
  </header>

  <main class="contact-page">
    <h2>Donnez votre avis/Contactez-nous</h2>
    <p>Pour toute question,commande personnalisée ou avis, envoyez-nous un message :</p>

    <form action="send_email.php" method="POST" id="contactForm" class="contact-form">
      <label>Nom 
        <input type="text" id="name" required />
      </label>
      <label>Email
        <input type="email" id="email" required />
      </label>
      <label>Message
        <textarea id="message" rows="5" required></textarea>
      </label>
      <button type="submit" class="btn-primary">Envoyer</button>
    </form>

    <div id="contactResult" class="notice" aria-live="polite"></div>
  </main>

  <footer>
    <p>&copy; 2025 MBOA OUTFIT — Tous droits réservés</p>
  </footer>

  
</body>
</html>
