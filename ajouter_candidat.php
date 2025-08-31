<?php
require 'config.php'; // Inclusion du fichier de configuration de la base de données

// Appel à la fonction getDbConnection pour établir la connexion
$conn = getDbConnection();

// Fonction pour vérifier un électeur dans la base de données
function verifierCandidat($numero_electeur, $conn) {
    $stmt = $conn->prepare("SELECT * FROM electeurs WHERE numero_electeur = ?");
    $stmt->execute([$numero_electeur]);
    $electeur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($electeur) {
        return ['exists' => true, 'electeur' => $electeur];
    }
    return ['exists' => false];
}

// Fonction pour enregistrer un candidat
function enregistrerCandidat($data, $conn) {
    $stmt = $conn->prepare("INSERT INTO candidats (numero_carte, email, telephone, parti, slogan, photo, couleur1, couleur2, couleur3, url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $data['numero_carte'],
        $data['email'],
        $data['telephone'],
        $data['parti'],
        $data['slogan'],
        $data['photo'],
        $data['couleur1'],
        $data['couleur2'],
        $data['couleur3'],
        $data['url']
    ]);
}

$errorMessage = '';
$feedbackMessage = '';
$isVerified = false;
$electeur = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['verifier'])) {
        $numeroCarte = $_POST['numero_carte'];
        $verification = verifierCandidat($numeroCarte, $conn);
        if ($verification['exists']) {
            $electeur = $verification['electeur'];
            $isVerified = true;
        } else {
            $errorMessage = 'Le candidat n\'est pas présent dans le fichier électoral.';
        }
    } elseif (isset($_POST['enregistrer'])) {
        $candidatInfo = [
            'numero_carte' => $_POST['numero_carte'],
            'email' => $_POST['email'],
            'telephone' => $_POST['telephone'],
            'parti' => $_POST['parti'],
            'slogan' => $_POST['slogan'],
            'photo' => $_POST['photo'],
            'couleur1' => $_POST['couleur1'],
            'couleur2' => $_POST['couleur2'],
            'couleur3' => $_POST['couleur3'],
            'url' => $_POST['url']
        ];
        if (enregistrerCandidat($candidatInfo, $conn)) {
            $feedbackMessage = 'Candidat enregistré avec succès !';
        } else {
            $feedbackMessage = 'Erreur lors de l\'enregistrement.';
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification et Enregistrement du Candidat</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
        }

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
            margin: 0;
        }

        .container {
            width: 80%;
            margin: 30px auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1, h2 {
            text-align: center;
            font-size: 1.5em;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 5px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f9f9f9;
            font-size: 1em;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-size: 1em;
        }

        button:hover {
            background-color: #45a049;
        }

        .error-message, .success-message {
            text-align: center;
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
        }

        .error-message {
            color: #d9534f;
            background-color: #f2dede;
            border: 1px solid #d9534f;
        }

        .success-message {
            color: #5bc0de;
            background-color: #d9edf7;
            border: 1px solid #5bc0de;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
        }

        .table th, .table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .table th {
            background-color: #f2f2f2;
        }

        .table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .container {
                width: 90%;
                padding: 15px;
            }

            header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <img src="senegal.svg" alt="Logo du Sénégal">
        <h1>Tableau de bord DGE</h1>
    </header>
    
    <div class="container">
        <h1>Vérification et Enregistrement du Candidat</h1>

        <!-- Formulaire de vérification -->
        <form method="POST">
            <div class="form-group">
                <label for="numero_carte">Numéro de Carte d'Électeur :</label>
                <input type="text" id="numero_carte" name="numero_carte" value="<?= isset($_POST['numero_carte']) ? $_POST['numero_carte'] : '' ?>" required>
            </div>
            <button type="submit" name="verifier">Vérifier</button>
        </form>

        <?php if ($errorMessage): ?>
            <p class="error-message"><?= $errorMessage ?></p>
        <?php endif; ?>

        <?php if ($isVerified && $electeur): ?>
            <h2>Informations du Candidat</h2>
            <table class="table">
                <tr><th>Nom</th><td><?= $electeur['nom'] ?></td></tr>
                <tr><th>Prénom</th><td><?= $electeur['prenom'] ?></td></tr>
                <tr><th>Date de Naissance</th><td><?= $electeur['date_naissance'] ?></td></tr>
                <tr><th>Lieu de Naissance</th><td><?= $electeur['lieu_naissance'] ?></td></tr>
                <tr><th>Sexe</th><td><?= $electeur['sexe'] ?></td></tr>
            </table>

            <!-- Formulaire d'enregistrement -->
            <h2>Informations Complémentaires</h2>
            <form method="POST">
               
                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="telephone">Téléphone :</label>
                    <input type="text" id="telephone" name="telephone" required>
                </div>
                <div class="form-group">
                    <label for="parti">Parti Politique :</label>
                    <input type="text" id="parti" name="parti" required>
                </div>
                <div class="form-group">
                    <label for="slogan">Slogan :</label>
                    <input type="text" id="slogan" name="slogan" required>
                </div>
                <div class="form-group">
                    <label for="photo">Photo (URL) :</label>
                    <input type="text" id="photo" name="photo">
                </div>
                <div class="form-group">
                    <label for="couleur1">Couleur 1 :</label>
                    <input type="text" id="couleur1" name="couleur1">
                </div>
                <div class="form-group">
                    <label for="couleur2">Couleur 2 :</label>
                    <input type="text" id="couleur2" name="couleur2">
                </div>
                <div class="form-group">
                    <label for="couleur3">Couleur 3 :</label>
                    <input type="text" id="couleur3" name="couleur3">
                </div>
                <div class="form-group">
                    <label for="url">URL d'informations supplémentaires :</label>
                    <input type="text" id="url" name="url">
                </div>
                <button type="submit" name="enregistrer">Enregistrer le Candidat</button>
            </form>
        <?php endif; ?>

        <?php if ($feedbackMessage): ?>
            <p class="<?= $feedbackMessage == 'Candidat enregistré avec succès !' ? 'success-message' : 'error-message' ?>"><?= $feedbackMessage ?></p>
        <?php endif; ?>
    </div>
</body>
</html>

