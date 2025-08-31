<?php
// Inclure le fichier de configuration de la base de données
include 'config.php';

// Établir la connexion à la base de données
$conn = getDbConnection();

// Démarrer la session
session_start();

// Récupérer la liste des candidats
$candidatsQuery = $conn->prepare("SELECT * FROM candidats");
$candidatsQuery->execute();
$candidats = $candidatsQuery->fetchAll();

// Initialiser un message de confirmation
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_candidat = htmlspecialchars($_POST['id_candidat']);
    $numero_electeur = $_SESSION['electeur_id'];

    // Vérifier si le parrainage a déjà été effectué
    $checkParrainage = $conn->prepare("SELECT * FROM parrainage WHERE numero_electeur = ? AND id_candidat = ?");
    $checkParrainage->execute([$numero_electeur, $id_candidat]);

    if ($checkParrainage->rowCount() > 0) {
        $message = "<p>Vous avez déjà parrainé ce candidat.</p>";
    } else {
        // Générer un numéro unique pour le parrainage
        $numero_unique = uniqid("SN-", true);

        // Insertion du parrainage dans la base de données
        $sql = "INSERT INTO parrainage (numero_electeur, id_candidat, numero_unique) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute([$numero_electeur, $id_candidat, $numero_unique])) {
            $message = "<p>Parrainage effectué avec succès ! Votre numéro unique est : $numero_unique</p>";
        } else {
            $message = "<p>Erreur lors du parrainage.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parrainage</title>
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
            justify-content: center;
        }

        /* En-tête */
        header {
            width: 100%;
            background-color: #0A6F3D; /* Vert officiel du Sénégal */
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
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

        /* Conteneur principal */
        .container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 80%;
            max-width: 800px;
            margin-top: 20px;
            text-align: center;
        }

        /* Liste des candidats */
        .candidats-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        /* Candidat individuel */
        .candidat-card {
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 180px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .candidat-card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .candidat-card img {
            width: 100%;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .candidat-card h3 {
            font-size: 18px;
            margin: 10px 0;
            color: #333;
        }

        .candidat-card p {
            font-size: 14px;
            color: #777;
        }

        .candidat-card button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        .candidat-card button:hover {
            background-color: #218838;
        }

        /* Message de confirmation */
        .message {
            margin-top: 20px;
            color: #28a745;
            font-size: 16px;
        }
    </style>
    <script>
        // Fonction pour afficher la confirmation de parrainage
        function confirmParrainage(candidatId) {
            if (confirm("Voulez-vous vraiment parrainer ce candidat ?")) {
                // Si l'utilisateur clique sur "Oui", soumettre le formulaire
                document.getElementById('parrainageForm' + candidatId).submit();
            } else {
                // Si l'utilisateur clique sur "Non", rediriger vers la page de parrainage
                window.location.href = "parrainage.php";
            }
        }
    </script>
</head>
<body>
    <header>
        <img src="senegal.svg" alt="Logo">
        <h1>Espace de Parrainage</h1>
    </header>

    <div class="container">
        <h2>Choisissez un candidat à parrainer</h2>
        
        <div class="candidats-list">
            <?php foreach ($candidats as $candidat): ?>
                <div class="candidat-card">
                <img src="<?php echo htmlspecialchars($candidat['photo']); ?>" alt="Photo de candidat">

                    <h3><?php echo $candidat['nom'] . ' ' . $candidat['prenom']; ?></h3>
                    <p><?php echo $candidat['slogan']; ?></p>
                    <form id="parrainageForm<?php echo $candidat['id']; ?>" method="post" action="parrainage.php" style="display: none;">
                        <input type="hidden" name="id_candidat" value="<?php echo $candidat['id']; ?>">
                    </form>
                    <button type="button" onclick="confirmParrainage(<?php echo $candidat['id']; ?>)">Parrainer</button>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="message">
            <?php echo $message; // Affiche le message de confirmation ou d'erreur ?>
        </div>
    </div>
</body>
</html>