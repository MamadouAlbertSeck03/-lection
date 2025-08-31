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

// Récupérer les informations du parrainage
$sql = "SELECT p.id, e.nom AS nom_electeur, e.numero_electeur, c.nom AS nom_candidat, p.statut, p.date_parrainage 
        FROM parrainages p
        JOIN electeurs e ON p.electeur_id = e.id
        JOIN candidats c ON p.candidat_id = c.id
        WHERE p.id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $parrainage_id]);
$parrainage = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$parrainage) {
    echo "Parrainage non trouvé.";
    exit;
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statut = $_POST['statut'];
    $date_parrainage = $_POST['date_parrainage'];

    // Mettre à jour le parrainage
    $sqlUpdate = "UPDATE parrainages SET statut = :statut, date_parrainage = :date_parrainage WHERE id = :id";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->execute([
        'statut' => $statut,
        'date_parrainage' => $date_parrainage,
        'id' => $parrainage_id
    ]);

    echo "Parrainage mis à jour avec succès.";
    header("Location: tableau_de_bord.php"); // Rediriger vers le tableau de bord
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un parrainage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Modifier le parrainage</h1>
        <form method="POST">
            <label for="nom_electeur">Nom de l'électeur :</label>
            <input type="text" id="nom_electeur" value="<?= htmlspecialchars($parrainage['nom_electeur']) ?>" disabled>

            <label for="numero_electeur">Numéro Électeur :</label>
            <input type="text" id="numero_electeur" value="<?= htmlspecialchars($parrainage['numero_electeur']) ?>" disabled>

            <label for="nom_candidat">Nom du candidat :</label>
            <input type="text" id="nom_candidat" value="<?= htmlspecialchars($parrainage['nom_candidat']) ?>" disabled>

            <label for="statut">Statut du parrainage :</label>
            <select id="statut" name="statut" required>
                <option value="en_attente" <?= $parrainage['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                <option value="valide" <?= $parrainage['statut'] === 'valide' ? 'selected' : '' ?>>Validé</option>
                <option value="rejete" <?= $parrainage['statut'] === 'rejete' ? 'selected' : '' ?>>Rejeté</option>
            </select>

            <label for="date_parrainage">Date de parrainage :</label>
            <input type="date" id="date_parrainage" name="date_parrainage" value="<?= htmlspecialchars($parrainage['date_parrainage']) ?>" required>

            <button type="submit">Enregistrer les modifications</button>
        </form>
    </div>
</body>
</html>