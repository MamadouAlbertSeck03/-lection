<?php
// Connexion à la base de données
include('config.php');

$pdo = getDbConnection();

// Fonction de contrôle du fichier (SHA256 et encodage UTF-8)
function controlerFichierElecteurs($file, $pdo) {
    // Vérifier l'empreinte SHA256
    $checksum = hash_file('sha256', $file['tmp_name']);
    
    // Vérifier l'encodage UTF-8
    $fileContent = file_get_contents($file['tmp_name']);
    if (!mb_check_encoding($fileContent, 'UTF-8')) {
        return "Le fichier n'est pas encodé en UTF-8.";
    }

    // Vérifier si l'empreinte SHA256 existe dans la base de données
    $query = "SELECT * FROM temp_fichier_electeurs WHERE checksum = :checksum";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['checksum' => $checksum]);
    $result = $stmt->fetch();

    if ($result) {
        return "Le fichier existe déjà.";
    }

    // Enregistrer l'empreinte et l'encodage dans la base de données
    $query = "INSERT INTO temp_fichier_electeurs (checksum, encodage) VALUES (:checksum, 'UTF-8')";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['checksum' => $checksum]);

    return null;
}

// Fonction pour contrôler les données des électeurs
function controlerElecteurs($pdo) {
    $query = "SELECT * FROM temp_fichier_electeurs";
    $stmt = $pdo->query($query);

    while ($row = $stmt->fetch()) {
        // Vérification des doublons et de la validité des données
        if (empty($row['numero_carte_identite']) || empty($row['numero_electeur'])) {
            // Ajouter erreur pour données manquantes
            $query = "INSERT INTO erreurs_fichier_electeurs (message_erreur, utilisateur, date_erreur, ip, fichier_id) VALUES ('Données manquantes', 'user', NOW(), '127.0.0.1', :fichier_id)";
            $stmt2 = $pdo->prepare($query);
            $stmt2->execute(['fichier_id' => $row['checksum']]);
        }
    }
}

// Fonction de validation et d'enregistrement définitif
function validerImportation($pdo) {
    // Transférer les données de la table temporaire vers la table persistante
    $query = "INSERT INTO electeurs (nom, prenom, date_naissance, numero_carte_identite, numero_electeur)
              SELECT nom, prenom, date_naissance, numero_carte_identite, numero_electeur
              FROM temp_fichier_electeurs";
    $pdo->exec($query);

    // Supprimer les données de la table temporaire
    $pdo->exec("DELETE FROM temp_fichier_electeurs");

    // Désactiver l'upload
    $pdo->exec("UPDATE settings SET EtatUploadElecteurs = 'Fermé' WHERE id = 1");

    echo "<script>afficherSuccès('Fichier validé et enregistré avec succès!');</script>";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $file = $_FILES['file'];

    // Vérifier si le fichier est un CSV
    if ($file['type'] != 'text/csv') {
        echo "<script>afficherErreurs(['Seuls les fichiers CSV sont autorisés.']);</script>";
        exit;
    }

    // Contrôler le fichier
    $erreur = controlerFichierElecteurs($file, $pdo);
    if ($erreur) {
        echo "<script>afficherErreurs(['$erreur']);</script>";
    } else {
        // Importer les données du CSV
        if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $nom = $data[0];
                $prenom = $data[1];
                $date_naissance = $data[2];
                $numero_carte_identite = $data[3];
                $numero_electeur = $data[4];
                
                // Insérer dans la table temporaire
                $query = "INSERT INTO temp_fichier_electeurs (nom, prenom, date_naissance, numero_carte_identite, numero_electeur) 
                          VALUES (:nom, :prenom, :date_naissance, :numero_carte_identite, :numero_electeur)";
                $stmt = $pdo->prepare($query);
                $stmt->execute([ 
                    ':nom' => $nom, 
                    ':prenom' => $prenom, 
                    ':date_naissance' => $date_naissance, 
                    ':numero_carte_identite' => $numero_carte_identite, 
                    ':numero_electeur' => $numero_electeur
                ]);
            }
            fclose($handle);
        }

        // Contrôler les électeurs
        controlerElecteurs($pdo);

        // Afficher message de succès
        echo "<script>afficherSuccès('Fichier importé avec succès.');</script>";
    }
}

// Validation du fichier
if (isset($_POST['valider'])) {
    validerImportation($pdo);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importation du fichier électoral</title>
    <style>
        /* Style global */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            justify-content: space-between;
        }

        /* En-tête */
        header {
            width: 100%;
            background-color: #0A6F3D; /* Vert officiel du Sénégal */
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Aligner à gauche */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        header img {
            height: 50px;
            margin-right: 20px;
        }

        header h1 {
            font-size: 24px;
            text-align: center;
            margin: 0;
        }

        .container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 80%;
            max-width: 600px;
            margin-top: 20px;
            text-align: center;
        }

        /* Style du formulaire */
        form {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
        }

        /* Zone de téléchargement de fichier */
        .file-input-container {
            position: relative;
            width: 100%;
            height: 50px;
            border: 2px dashed #0A6F3D;
            border-radius: 8px;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .file-input-container:hover {
            background-color: #e8f5e6;
            border-color: #28a745;
        }

        input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-text {
            font-size: 16px;
            color: #333;
            text-align: center;
        }

        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }

        /* Message d'erreur et succès */
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            display: none; /* Les messages sont cachés par défaut */
            font-size: 16px;
            line-height: 1.5;
            text-align: left;
            animation: fadeIn 0.5s ease-out;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .message i {
            margin-right: 15px;
            font-size: 20px;
        }

        /* Style pour les erreurs */
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Style pour les succès */
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        /* Animation d'apparition */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Pied de page */
        footer {
            width: 100%;
            background-color: #0A6F3D; /* Même vert que l'en-tête */
            color: white;
            text-align: center;
            padding: 10px;
            position: relative;
            bottom: 0;
        }

    </style>
</head>
<body>
    <!-- En-tête avec le logo du Sénégal -->
    <header>
        <img src="senegal.svg" alt="Logo du Sénégal"> <!-- Remplacer par l'URL de votre logo -->
        <h1>Gouvernement du Sénégal</h1>
    </header>

    <!-- Contenu principal -->
    <div class="container">
        <form action="importation_fichier.php" method="post" enctype="multipart/form-data">
            <label for="file">Sélectionner le fichier CSV :</label>
            <!-- Zone d'importation de fichier -->
            <div class="file-input-container">
                <input type="file" name="file" id="file" accept=".csv" required>
                <span class="file-input-text">Cliquez pour sélectionner un fichier CSV</span>
            </div>
            <input type="submit" value="Importer" name="submit">
        </form>

        <!-- Formulaire pour valider l'importation -->
        <form action="importation_fichier.php" method="post">
            <input type="submit" name="valider" value="Valider l'importation">
        </form>
    </div>

    <footer>
        &copy; 2025 Gouvernement du Sénégal
    </footer>

    <script>
        // Fonction pour afficher les erreurs
        function afficherErreurs(messages) {
            let messageContainer = document.createElement('div');
            messageContainer.classList.add('message', 'error');
            messages.forEach(message => {
                let messageEl = document.createElement('div');
                messageEl.textContent = message;
                messageContainer.appendChild(messageEl);
            });
            document.body.appendChild(messageContainer);
            messageContainer.style.display = 'block';
        }

        // Fonction pour afficher les messages de succès
        function afficherSuccès(message) {
            let messageContainer = document.createElement('div');
            messageContainer.classList.add('message', 'success');
            let messageEl = document.createElement('div');
            messageEl.textContent = message;
            messageContainer.appendChild(messageEl);
            document.body.appendChild(messageContainer);
            messageContainer.style.display = 'block';
        }
    </script>
</body>
</html>
