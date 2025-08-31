<?php
// Configuration des paramètres de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'projetbd'); // Remplacez 'votre_base' par le nom de votre base de données
define('DB_USER', 'root'); // Remplacez 'votre_user' par votre nom d'utilisateur
define('DB_PASSWORD', ''); // Remplacez 'votre_password' par votre mot de passe

// Fonction pour établir la connexion à la base de données
function getDbConnection() {
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';port=3306;dbname=' . DB_NAME, DB_USER, DB_PASSWORD);        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage() . " Code : " . $e->getCode());
    }
}
?>
