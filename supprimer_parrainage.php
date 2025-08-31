<?php
// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inclure le fichier de configuration
include('config.php');

// Vérifier si l'ID du parrainage est passé en paramètre
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID du parrainage manquant.";
    exit;
}

$parrainage_id = $_GET['id'];

// Connexion à la base de données
try {
    $conn = getDbConnection();
} catch (Exception $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}

// Supprimer le parrainage
$sql = "DELETE FROM parrainages WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $parrainage_id]);

echo "Parrainage supprimé avec succès.";
header("Location: tableau_de_bord.php"); // Rediriger vers le tableau de bord
exit;
?>