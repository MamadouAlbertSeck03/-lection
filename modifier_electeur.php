<?php
// Inclure la configuration
include('config.php');

// Récupérer l'ID de l'électeur à modifier
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Connexion à la base de données
    try {
        $conn = getDbConnection();
    } catch (Exception $e) {
        echo "Erreur de connexion : " . $e->getMessage();
        exit;
    }

    // Requête pour récupérer les informations de l'électeur
    $sql = "SELECT * FROM electeurs WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Vérifier si l'électeur existe
    if ($stmt->rowCount() > 0) {
        $electeur = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "Électeur non trouvé.";
        exit;
    }

    // Traitement du formulaire de modification
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $date_naissance = $_POST['date_naissance'];
        $numero_carte_identite = $_POST['numero_carte_identite'];
        $numero_electeur = $_POST['numero_electeur'];

        // Requête de mise à jour
        $update_sql = "UPDATE electeurs SET 
                        nom = :nom, 
                        prenom = :prenom, 
                        date_naissance = :date_naissance, 
                        numero_carte_identite = :numero_carte_identite, 
                        numero_electeur = :numero_electeur
                      WHERE id = :id";

        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bindParam(':nom', $nom);
        $update_stmt->bindParam(':prenom', $prenom);
        $update_stmt->bindParam(':date_naissance', $date_naissance);
        $update_stmt->bindParam(':numero_carte_identite', $numero_carte_identite);
        $update_stmt->bindParam(':numero_electeur', $numero_electeur);
        $update_stmt->bindParam(':id', $id);

        if ($update_stmt->execute()) {
            echo "<div class='alert success'>Électeur modifié avec succès.</div>";
        } else {
            echo "<div class='alert error'>Erreur lors de la modification de l'électeur.</div>";
        }
    }
} else {
    echo "<div class='alert error'>ID d'électeur manquant.</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'électeur</title>
    <link rel="stylesheet" href="styles.css"> <!-- Lien vers votre fichier CSS -->
</head>
<body>
    <header>
        <img src="senegal.svg" alt="Logo du Sénégal">
        <h1>Modifier les informations de l'électeur</h1>
    </header>

    <div class="container">
        <div class="content">
            <h2>Modifier l'électeur : <?php echo htmlspecialchars($electeur['nom'] . ' ' . $electeur['prenom']); ?></h2>

            <form method="POST">
                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($electeur['nom']); ?>" required><br>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($electeur['prenom']); ?>" required><br>
                </div>

                <div class="form-group">
                    <label for="date_naissance">Date de naissance :</label>
                    <input type="date" id="date_naissance" name="date_naissance" value="<?php echo htmlspecialchars($electeur['date_naissance']); ?>" required><br>
                </div>

                <div class="form-group">
                    <label for="numero_carte_identite">Numéro Carte d'Identité :</label>
                    <input type="text" id="numero_carte_identite" name="numero_carte_identite" value="<?php echo htmlspecialchars($electeur['numero_carte_identite']); ?>" required><br>
                </div>

                <div class="form-group">
                    <label for="numero_electeur">Numéro Électeur :</label>
                    <input type="text" id="numero_electeur" name="numero_electeur" value="<?php echo htmlspecialchars($electeur['numero_electeur']); ?>" required><br>
                </div>

                <div class="button-group">
                    <input type="submit" value="Mettre à jour" class="button confirm">
                    <button type="button" class="button cancel" onclick="window.location.href='index.php'">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #0A6F3D;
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

        .container {
            display: flex;
            justify-content: center;
            margin: 20px;
        }

        .content {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 60%;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-size: 16px;
            margin-bottom: 5px;
            display: block;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .button-group {
            display: flex;
            justify-content: space-evenly;
            margin-top: 20px;
        }

        .button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .confirm {
            background-color: #28a745;
            color: white;
        }

        .confirm:hover {
            background-color: #218838;
        }

        .cancel {
            background-color: #dc3545;
            color: white;
        }

        .cancel:hover {
            background-color: #c82333;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert.success {
            background-color: #28a745;
            color: white;
        }

        .alert.error {
            background-color: #dc3545;
            color: white;
        }
    </style>
</body>
</html>
