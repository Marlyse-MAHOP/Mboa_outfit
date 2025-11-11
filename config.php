<?php
// config.php : connexion à la base de données

$host = 'localhost'; // ou l'IP de ton serveur MySQL
$db   = 'mboa_outfit';
$user = 'root'; // ton utilisateur MySQL
$pass = '';     // ton mot de passe MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // pour attraper les erreurs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // pour tester la connexion (tu peux commenter après)
    //echo "Connexion réussie !";
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
