<?php
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Supprimer l'image si elle existe
    $stmtImg = $pdo->prepare("SELECT image_url FROM produits WHERE id = :id");
    $stmtImg->execute(['id' => $id]);
    $p = $stmtImg->fetch(PDO::FETCH_ASSOC);

    if ($p && !empty($p['image_url']) && file_exists('uploads/' . $p['image_url'])) {
        unlink('uploads/' . $p['image_url']);
    }

    // Supprimer le p de la base
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id = :id");
    $stmt->execute(['id' => $id]);

    header('Location: admin_produits.php'); // retour au tableau
    exit;
}
?>
