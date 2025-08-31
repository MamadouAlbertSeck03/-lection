<?php 
// Inclure la configuration
include('config.php');

// Récupérer l'ID du candidat à modifier
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Connexion à la base de données
    try {
        $conn = getDbConnection();
    } catch (Exception $e) {
        echo "Erreur de connexion : " . $e->getMessage();
        exit;
    }

    // Requête pour récupérer les informations du candidat
    $sql = "SELECT * FROM candidats WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Vérifier si le candidat existe
    if ($stmt->rowCount() > 0) {
        $candidat = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "Candidat non trouvé.";
        exit;
    }

    // Traitement du formulaire de modification
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $telephone = $_POST['telephone'];
        $parti = $_POST['parti'];
        
        // Requête de mise à jour
        $update_sql = "UPDATE candidats SET 
                        nom = :nom, 
                        prenom = :prenom, 
                        email = :email, 
                        telephone = :telephone, 
                        nom_parti = :parti 
                      WHERE id = :id";

        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bindParam(':nom', $nom);
        $update_stmt->bindParam(':prenom', $prenom);
        $update_stmt->bindParam(':email', $email);
        $update_stmt->bindParam(':telephone', $telephone);
        $update_stmt->bindParam(':parti', $nom_parti);
        $update_stmt->bindParam(':id', $id);

        if ($update_stmt->execute()) {
            echo "<div class='alert success'>Candidat modifié avec succès.</div>";
        } else {
            echo "<div class='alert error'>Erreur lors de la modification du candidat.</div>";
        }
    }
} else {
    echo "<div class='alert error'>ID du candidat manquant.</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Candidat</title>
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
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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
            width: 50%;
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
            justify-content: space-between;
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
</head>
<body>
    <header>
        <h1>Modifier les informations du candidat</h1>
    </header>

    <div class="container">
        <div class="content">
            <h2>Modifier : <?php echo htmlspecialchars($candidat['nom'] . ' ' . $candidat['prenom']); ?></h2>

            <form method="POST">
                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($candidat['nom']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($candidat['prenom']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($candidat['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="telephone">Téléphone :</label>
                    <input type="text" id="telephone" name="telephone" value="<?php echo htmlspecialchars($candidat['telephone']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="parti">Parti Politique :</label>
                    <input type="text" id="parti" name="parti" value="<?php echo htmlspecialchars($candidat['nom_parti']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="photo">Photo :</label>
                    <div class="photo-preview">
                        <img src="<?php echo htmlspecialchars($candidat['photo']); ?>" alt="Photo du candidat">
                    </div>
                    <input type="file" id="photo" name="photo" accept="image/*">
                </div>

                <div class="button-group">
                    <input type="submit" value="Mettre à jour" class="button confirm">
                    <button type="button" class="button cancel" onclick="window.location.href='index.php'">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>