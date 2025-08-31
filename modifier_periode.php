<?php
// Inclure la configuration pour la connexion à la base de données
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

    // Récupérer les données actuelles de la période
    $sql = "SELECT * FROM periodes_parrainage WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $periode = $stmt->fetch();

    // Vérifier si la période existe
    if (!$periode) {
        echo "Période non trouvée.";
        exit;
    }

    // Si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = $_POST['nom'];
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];

        // Préparation de la requête de mise à jour
        $updateSql = "UPDATE periodes SET nom = :nom, date_debut = :date_debut, date_fin = :date_fin WHERE id = :id";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bindParam(':nom', $nom);
        $updateStmt->bindParam(':date_debut', $date_debut);
        $updateStmt->bindParam(':date_fin', $date_fin);
        $updateStmt->bindParam(':id', $id);

        if ($updateStmt->execute()) {
            echo "Période mise à jour avec succès.";
            header('Location: index.php'); // Redirection vers la page de gestion des périodes
            exit;
        } else {
            echo "Erreur lors de la mise à jour de la période.";
        }
    }
} else {
    echo "ID manquant.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une période de parrainage</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* style.css */

        /* Reset des marges et paddings */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Corps de la page */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
        }

        /* En-tête */
        header {
            background-color: #0A6F3D; /* Vert officiel du Sénégal */
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        header img {
            height: 50px;
        }

        header h1 {
            font-size: 24px;
        }

        /* Conteneur principal */
        .container {
            max-width: 800px;
            margin: 30px auto;
            background-color: white;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        /* Formulaire */
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Champs du formulaire */
        label {
            font-size: 1rem;
            color: #333;
        }

        input[type="text"], input[type="date"] {
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f9f9f9;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus, input[type="date"]:focus {
            border-color: #4CAF50;
            outline: none;
        }

        /* Bouton de soumission */
        button[type="submit"] {
            background-color: #0A6F3D;
            color: white;
            padding: 15px;
            font-size: 1.1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color:#0A6F3D;
        }

        /* Message d'erreur */
        .error {
            color: red;
            font-size: 1rem;
            margin-top: 10px;
        }

        /* Responsivité */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
                margin: 10px;
            }

            header h1 {
                font-size: 1.5rem;
            }

            button[type="submit"] {
                font-size: 1rem;
            }
        }

    </style>
</head>
<body>
    <header>
        <img src="senegal.svg" alt="Logo du Sénégal">
        <h1>Modifier une période de parrainage</h1>
    </header>

    <div class="container">
        <form method="POST" action="modifier_periode.php?id=<?php echo $periode['id']; ?>">
            <label for="date_debut">Date de début :</label>
            <input type="date" name="date_debut" id="date_debut" value="<?php echo $periode['date_debut']; ?>" required>

            <label for="date_fin">Date de fin :</label>
            <input type="date" name="date_fin" id="date_fin" value="<?php echo $periode['date_fin']; ?>" required>

            <label for="nom">Statut</label>
            <input type="text" name="statut" id="statut" value="<?php echo htmlspecialchars($periode['statut']); ?>" required>

            <button type="submit">Modifier la période</button>
        </form>
    </div>
</body>
</html>
