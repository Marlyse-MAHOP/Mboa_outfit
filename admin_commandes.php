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




// Suppression produit
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $pdo->prepare("DELETE FROM produits WHERE id = ?")->execute([$id]);
}

// Récupération produits
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM commandes WHERE id LIKE ? OR statut LIKE ? OR total LIKE ?";
$stmt = $pdo->prepare($query);
$stmt->execute(["%$search%", "%$search%", "%$search%"]);
$commande = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Admin - Gestion des commandes</title>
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

</style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="admin-wrap">
  <aside class="admin-nav">
    <h2>Admin</h2>
    <a href="admin_dashboard.php">dashboard</a>
    <a href="admin_produits.php">Produits</a>
    <a href="admin_utilisateurs.php">Utilisateurs</a>
    <a href="admin_commandes.php">Commandes</a>
    <a href="index.php">Retour au site</a>
  </aside>

  <main class="admin-main">
    <h1>Gestion des commandes en toute sécurité !</h1>

    <div class="action-bar">
      <form method="GET">
        <input type="text" name="search" placeholder="search..." value="<?php echo htmlspecialchars($search); ?>">
      </form>
      
    </div>

    <table>
      <thead>
        <tr>				

          <th>ID</th>
          <th>Utilisateur_id</th>
          <th>date_commande</th>
          <th>statut</th>
          <th>total</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($commande as $c): ?>
          <tr>
            <td><?= $p['id'] ?></td>
           
            <td><?= htmlspecialchars($p['Utilisateur_id']) ?></td>
            <td><?= htmlspecialchars($p['date_commande']) ?></td>
            <td><?= htmlspecialchars($p['statut']) ?></td>
            <td><?= htmlspecialchars($p['total']) ?>FAFC</td>
    
            <td class="action-links">
              <a href="modifier_produit.php?id=<?= $commande['id'] ?>">Modifier</a>

              <a href="supprimer_produit.php?id=<?= $commande['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>

            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</div>







<?php include 'footer.php'; ?>
</body>
</html>
