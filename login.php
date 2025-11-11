<?php
session_start();
require 'config.php'; // connexion PDO

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    // récupération de l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND role = ?");
    $stmt->execute([$email, $role]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
    $_SESSION['user'] = [
        'id' => $user['id'],
        'prenom' => $user['prenom'],
        'nom' => $user['nom'],
        'role' => $user['role']
    ];

    // redirection selon le rôle
    if ($user['role'] === 'admin') {
        header('Location: admin_dashboard.php');
    } else {
        header('Location: index.php');
    }
    exit;
}
}
?>

<!DOCTYPE html>

<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion - MBOA OUTFIT</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main class="login-page">
  <div class="login-container">
    <h2>Connexion</h2>


<?php if ($error) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>

<form method="POST" action="login.php" class="login-form">
    <label for="email">Adresse e-mail</label>
    <input type="email" id="email" name="email" placeholder="Entrez votre e-mail" required>

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" placeholder="Mot de passe" required>

    <label for="role">Rôle</label>
    <select id="role" name="role" required>
        <option value="">--Choisir--</option>
        <option value="admin">Admin</option>
        <option value="client">Client</option>
    </select>

    <button type="submit" class="btn-add">Se connecter</button>

    <p class="login-switch">Pas encore de compte ? <a href="singin.php">Créer un compte</a></p>
</form>


  </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
