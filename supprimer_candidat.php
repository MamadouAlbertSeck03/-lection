<?php
// Inclure la configuration
include('config.php');

// Vérifier si l'ID est passé dans l'URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Connexion à la base de données
    try {
        $conn = getDbConnection();
    } catch (Exception $e) {
        echo "Erreur de connexion : " . $e->getMessage();
        exit;
    }

    // Vérifier si l'électeur est référencé dans la table parrainages
    $checkParrainageSql = "SELECT COUNT(*) FROM parrainages WHERE electeur_id = :id";
    $checkStmt = $conn->prepare($checkParrainageSql);
    $checkStmt->bindParam(':id', $id);
    $checkStmt->execute();
    $count = $checkStmt->fetchColumn();

    if ($count > 0) {
        // Si l'électeur est référencé, supprimer d'abord les parrainages
        $deleteParrainageSql = "DELETE FROM parrainages WHERE electeur_id = :id";
        $deleteParrainageStmt = $conn->prepare($deleteParrainageSql);
        $deleteParrainageStmt->bindParam(':id', $id);
        
        if ($deleteParrainageStmt->execute()) {
            echo "Les parrainages ont été supprimés avec succès. <br>";
        } else {
            echo "Erreur lors de la suppression des parrainages.<br>";
            exit;
        }
    }

    // Requête pour supprimer l'électeur
    $sql = "DELETE FROM electeurs WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo "Électeur supprimé avec succès. <br>";
        // Rediriger après la suppression (par exemple, vers la page d'accueil)
        header("Location: tableaudebord_DGE.php");
        exit;
    } else {
        echo "Erreur lors de la suppression de l'électeur. <br>";
    }
} else {
    echo "ID manquant.<br>";
}
?>
