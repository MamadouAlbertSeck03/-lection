<?php
session_start();

// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inclure le fichier de configuration
include('config.php');

// Connexion à la base de données
try {
    $conn = getDbConnection();
} catch (Exception $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    // Vérifier si l'utilisateur est un membre du DGE
    $sqlDGE = "SELECT * FROM membreDGE WHERE email = :email";
    $stmtDGE = $conn->prepare($sqlDGE);
    $stmtDGE->execute(['email' => $email]);
    $membreDGE = $stmtDGE->fetch(PDO::FETCH_ASSOC);

    if ($membreDGE && password_verify($mot_de_passe, $membreDGE['mot_de_passe'])) {
        // Connexion réussie en tant que membre du DGE
        $_SESSION['membre_id'] = $membreDGE['id'];
        $_SESSION['role'] = 'dge';
        header("Location: tableaudebordDGE.php");
        exit;
    }

    // Vérifier si l'utilisateur est un électeur
    $sqlElecteur = "SELECT * FROM electeurs WHERE email = :email";
    $stmtElecteur = $conn->prepare($sqlElecteur);
    $stmtElecteur->execute(['email' => $email]);
    $electeur = $stmtElecteur->fetch(PDO::FETCH_ASSOC);

    if ($electeur && password_verify($mot_de_passe, $electeur['mot_de_passe'])) {
        // Connexion réussie en tant qu'électeur
        $_SESSION['electeur_id'] = $electeur['id'];
        $_SESSION['role'] = 'electeur';
        header("Location: parrainage.php");
        exit;
    }

    // Vérifier si l'utilisateur est un candidat
    $sqlCandidat = "SELECT * FROM candidats WHERE email = :email";
    $stmtCandidat = $conn->prepare($sqlCandidat);
    $stmtCandidat->execute(['email' => $email]);
    $candidat = $stmtCandidat->fetch(PDO::FETCH_ASSOC);

    if ($candidat && password_verify($mot_de_passe, $candidat['mot_de_passe'])) {
        // Connexion réussie en tant que candidat
        $_SESSION['candidat_id'] = $candidat['id'];
        $_SESSION['role'] = 'candidat';
        header("Location: interfacecandidat.php");
        exit;
    }

    // Si aucune correspondance n'est trouvée
    $erreur = "Email ou mot de passe incorrect.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        /* Style global */
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #0A6F3D, #28a745);
            margin: 0;
            color: #fff;
            height: 100vh; /* Prend toute la hauteur de la fenêtre */
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        header {
            background-color: #0A6F3D;
            color: white;
            padding: 20px 40px;
            width: 100%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
        }

        header img {
            height: 50px;
            vertical-align: middle;
        }

        header h1 {
            font-size: 24px;
            display: inline-block;
            margin-left: 20px;
            vertical-align: middle;
        }

        /* Centrer le formulaire */
        .connexion-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1; /* Prend l'espace restant pour centrer verticalement */
        }

        .connexion-box {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
            animation: fadeIn 0.5s ease-in-out;
            position: relative;
            z-index: 5;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .connexion-box h2 {
            margin-bottom: 20px;
            color: #0A6F3D;
            font-size: 24px;
            font-weight: bold;
        }

        /* Champs de formulaire */
        .connexion-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .connexion-box input:focus {
            border-color: #28a745;
            outline: none;
        }

        /* Bouton de connexion */
        .connexion-box button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .connexion-box button:hover {
            background-color: #218838;
        }

        /* Message d'erreur */
        .erreur {
            color: #ff4d4d;
            margin-bottom: 15px;
            font-size: 14px;
        }

        /* Lien pour s'inscrire */
        .inscription-link {
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }

        .inscription-link a {
            color: #28a745;
            text-decoration: none;
            font-weight: bold;
        }

        .inscription-link a:hover {
            text-decoration: underline;
        }

        /* Mobile */
        @media (max-width: 480px) {
            .connexion-box {
                width: 90%;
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
        <h1>Connexion</h1>
    </header>

    <div class="connexion-container">
        <div class="connexion-box">
            <h2>Connexion</h2>
            <?php if (isset($erreur)): ?>
                <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
                <button type="submit">Se connecter</button>
            </form>
            <div class="inscription-link">
                Pas encore inscrit ? <a href="inscription.php">Créer un compte</a>
            </div>
        </div>
    </div>

</body>
</html>
