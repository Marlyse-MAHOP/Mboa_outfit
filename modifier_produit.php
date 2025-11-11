<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header('Location: admin_p.php');
    exit;
}

$id = (int)$_GET['id'];

// Récupérer le p
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = :id");
$stmt->execute(['id' => $id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    die("p introuvable");
}

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $categorie_id = $_POST['categorie_id'];

    // Gérer image si uploadé
    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
    } else {
        $image = $p['image_url']; // garder l’ancienne image
    }

    $stmtUpdate = $pdo->prepare("UPDATE produits SET nom=:nom, prix=:prix, categorie_id=:cat, image_url=:image WHERE id=:id");
    $stmtUpdate->execute([
        'nom' => $nom,
        'prix' => $prix,
        'cat' => $categorie_id,
        'image' => $image,
        'id' => $id
    ]);

    header('Location: admin_produits.php');
    exit;
}

// Récupérer toutes les catégories pour le select
$stmtCat = $pdo->query("SELECT * FROM categories ORDER BY nom");
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="post" enctype="multipart/form-data">
    Nom: <input type="text" name="nom" value="<?= htmlspecialchars($p['nom']) ?>"><br>
    Prix: <input type="text" name="prix" value="<?= htmlspecialchars($p['prix']) ?>"><br>
    Catégorie:
    <select name="categorie_id">
        <?php foreach($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $cat['id']==$p['categorie_id']?'selected':'' ?>><?= htmlspecialchars($cat['nom']) ?></option>
        <?php endforeach; ?>
    </select><br>
    Image: <input type="file" name="image"><br>
    <button type="submit">Modifier</button>
</form>
