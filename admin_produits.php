<?php
session_start();
require 'config.php';

$success = '';
$error = '';


// Sécurité : réservé aux admins
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: index.php');
  exit;
}

// Traitement ajout produit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $description = $_POST['description'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    $taille = $_POST['taille'] ?? '';
    $image = $_FILES['image']['name'] ?? '';

    if (empty($nom) || empty($prix) || empty($categorie)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {
        $target = "uploads/" . basename($image);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $stmt = $pdo->prepare("INSERT INTO produits (nom, description, prix, categorie_id, taille, image_url) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nom, $description, $prix, $categorie, $taille, $image]);
            $success = "Produit ajouté avec succès !";
        } else {
            $error = "Erreur lors du téléchargement de l'image.";
        }
    }
}


// Suppression produit
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $pdo->prepare("DELETE FROM produits WHERE id = ?")->execute([$id]);
}

// Récupération produits
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM produits WHERE nom LIKE ? OR taille LIKE ? OR prix LIKE ?";
$stmt = $pdo->prepare($query);
$stmt->execute(["%$search%", "%$search%", "%$search%"]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Admin - Gestion des Produits</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<style>
/* === STYLE GLOBAL === */
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #9d9b9b;
  color: #f5f5f5;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
header, footer {
  background: #111;
  color: #f5f5f5;
  
}
footer {
  text-align: center;
  padding: 10px;
  font-size: 0.9rem;
  margin-top: auto;
}
.admin-wrap {
  flex: 1;
  display: flex;
  min-height: calc(100vh - 120px);
}
.admin-nav {
  width: 240px;
  background: #111;
  padding: 25px 20px;
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  overflow-y: auto;
  margin-top: 100px;
}
.admin-nav h2 {
  font-size: 1.3rem;
  color: #8b4513;
  margin-bottom: 20px;
}
.admin-nav a {
  color: #ddd;
  text-decoration: none;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 8px;
  transition: background 0.3s;
}
.admin-nav a:hover {
  background: #8b4513;
  color: #fff;
}
.admin-main {
  flex: 1;
  padding: 30px;
  margin-left: 260px;
  background: #1e1e1e;
  display: flex;
  flex-direction: column;
  gap: 20px;
}
h1 {
  color: #8b4513;
  margin-top: 0;
}

/* === BARRE D’ACTION === */
.action-bar {
  display: flex;
  justify-content: space-between;
    gap:600px;
  
}
.action-bar input {
  padding: 7px 10px;
  border-radius: 6px;
  width: 100px;
 
}
.action-bar button {
  background: #8b4513;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
}
.action-bar button:hover {
  background: #a75b28;
}

/* === TABLEAU === */
table {
  width: 100%;
  border-collapse: collapse;
  background: #2a2a2a;
  color: #fff;
  border-radius: 8px;
  overflow: hidden;
}
th, td {
  padding: 12px;
  border-bottom: 1px solid #444;
  text-align: left;
}
th {
  background: #111;
  color: #8b4513;
}
td img {
  width: 60px;
  height: 60px;
  object-fit: cover;
  border-radius: 4px;
}
.action-links a {
  color: #d2955c;
  text-decoration: none;
  margin-right: 10px;
}
.action-links a:hover {
  text-decoration: underline;
}

/* === MODAL (formulaire d’ajout) === */
.overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.7);
  display: none;
  justify-content: center;
  align-items: center;
  
}
.modal {
  background: #2a2a2a;
  padding: 25px;
  border-radius: 8px;
  margin-top:150px ;
  width: 400px;
}
.modal h3 {
  color: #8b4513;
  margin-top: 0;
}
.modal label {
  display: block;
  margin-top: 5px;
}
.modal input, .modal select, .modal textarea {
  width: 100%;
  padding: 8px;
  border-radius: 6px;
  margin-top: 5px;
}
.modal button {
  margin-top: 15px;
  width: 100%;
  padding: 10px;
  background: #8b4513;
  color: #fff;
  border-radius: 6px;
  cursor: pointer;
}
.modal button:hover {
  background: #a75b28;
}
.msg {
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 6px;
  font-weight: bold;
  text-align: center;
}
.msg.success {
  background: #2e7d32;
  color: #fff;
}
.msg.error {
  background: #c62828;
  color: #fff;
}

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
    <h1>Gestion des produits en toute sécurité !</h1>

    <div class="action-bar">
      <form method="GET">
        <input type="text" name="search" placeholder="search..." value="<?php echo htmlspecialchars($search); ?>">
      </form>
      <button id="openModal">+ Ajouter produit</button>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Image</th>
          <th>Nom</th>
          <th>Description</th>
          <th>Prix</th>
          <th>Taille</th>
          <th>Catégorie</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produits as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td><?php if ($p['image_url']) echo "<img src='uploads/{$p['image_url']}'>"; ?></td>

            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= htmlspecialchars($p['description']) ?></td>
            <td><?= htmlspecialchars($p['prix']) ?>FAFC</td>
            <td><?= htmlspecialchars($p['taille']) ?></td>
            <td><?= htmlspecialchars($p['categorie_id']) ?></td>
            <td class="action-links">
              <a href="modifier_produit.php?id=<?= $p['id'] ?>">Modifier</a>

              <a href="supprimer_produit.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>

            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</div>

<!-- MODAL FORM -->
<div class="overlay" id="overlay">
  <div class="modal">
    <h3>Ajouter un produit</h3>
    <form method="POST" enctype="multipart/form-data">
      <label>Nom :</label>
      <input type="text" name="nom" required>

      <label>Description :</label>
      <textarea name="description" required></textarea>

      <label>Prix (FAFC) :</label>
      <input type="number" step="0.01" name="prix" required>

      <label>Catégorie :</label>
      <input type="text" name="categorie" required>

      <label>Taille :</label>
      <input type="text" name="taille" required>

      <label>Image :</label>
      <input type="file" name="image" accept="image/*" required>

      <button type="submit" name="ajouter_produit">Ajouter</button>
    </form>
  </div>
</div>



<script>
const modal = document.getElementById('overlay');
const openBtn = document.getElementById('openModal');

openBtn.addEventListener('click', () => modal.style.display = 'flex');
modal.addEventListener('click', e => {
  if (e.target === modal) modal.style.display = 'none';
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>
