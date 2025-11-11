<?php
session_start();
require 'config.php'; // connexion PDO

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = $_POST['prenom'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';

    // vérifications simples
    if ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas";
    } elseif (empty($role)) {
        $error = "Veuillez choisir un rôle";
    } else {
        // vérifier si email existe déjà
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé";
        } else {
            // tout est OK, on hash le mot de passe
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (prenom, nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$prenom, $nom, $email, $hashed_password, $role]);
            $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
        }
    }
}
?>



<!DOCTYPE html>

<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription - MBOA OUTFIT</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
  <?php include 'header.php'; ?>


<main>

<?php
if ($error) echo "<p style='color:red;'>$error</p>";
if ($success) echo "<p style='color:green;'>$success</p>";
?>

<form method="POST" action="singin.php">
  <h2>Créer un compte</h2>
    <label>Prénom :</label>
    <input type="text" name="prenom" required>
    <br>


<label>Nom :</label>
<input type="text" name="nom" required>
<br>

<label>Email :</label>
<input type="email" name="email" required>
<br>

<label>Mot de passe :</label>
<input type="password" name="password" required>
<br>

<label>Confirmer mot de passe :</label>
<input type="password" name="confirm_password" required>
<br>

<label>Rôle :</label>
<select name="role" required>
    <option value="">--Choisir--</option>
    <option value="admin">Admin</option>
    <option value="client">Client</option>
</select>
<br>

<button type="submit">S’inscrire</button>

<p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
</form>



</main>

</body>
</html>
<?php include 'footer.php'; ?>

