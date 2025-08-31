<?php
// Simuler un candidat connecté (Amadou Diouf)
$candidat_id = 1; // ID fictif pour Amadou Diouf
$candidat_nom = "Amadou Diouf"; // Nom fictif du candidat

// Simuler les données de parrainages (remplaçant la récupération depuis la base de données)
$parrainages = [
    [
        'id' => 1,
        'nom_electeur' => 'Moussa',
        'prenom_electeur' => 'Sow',
        'numero_electeur' => '123456789',
        'date_parrainage' => '2025-03-15',
        'statut' => 'Validé'
    ],
    [
        'id' => 2,
        'nom_electeur' => 'Fatou',
        'prenom_electeur' => 'Diao',
        'numero_electeur' => '987654321',
        'date_parrainage' => '2025-03-16',
        'statut' => 'En attente'
    ]
];

// Générer un nouveau code de sécurité (exemple simplifié)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generer_code'])) {
    $nouveau_code = bin2hex(random_bytes(8)); // Générer un code aléatoire
    $message_succes = "Nouveau code de sécurité généré : " . $nouveau_code;
}

// Déconnexion (exemple de traitement de la déconnexion)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deconnexion'])) {
    // Logique de déconnexion (redirection, destruction de session, etc.)
    header("Location: login.php"); // Redirection vers une page de login fictive
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interface Candidat - Suivi des parrainages</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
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

        .candidat-info {
            font-size: 18px;
            color: white;
        }

        .container {
            padding: 20px;
        }

        h2 {
            color: #0A6F3D;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #28a745;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .button:hover {
            background-color: #218838;
        }

        .message-succes {
            color: green;
            margin-bottom: 20px;
        }

        .deconnexion-btn {
            background-color: #dc3545; /* Rouge pour la déconnexion */
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }

        .deconnexion-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <header>
        <img src="senegal.svg" alt="Logo du Sénégal">
        <h1>Suivi des parrainages</h1>
        <div class="candidat-info">
            <span>Candidat : <?= htmlspecialchars($candidat_nom) ?></span>
            <!-- Bouton de déconnexion -->
            <form method="POST" style="display:inline;">
                <button type="submit" name="deconnexion" class="deconnexion-btn">Déconnexion</button>
            </form>
        </div>
    </header>

    <div class="container">
        <!-- Bouton pour générer un nouveau code de sécurité -->
        <form method="POST">
            <button type="submit" name="generer_code" class="button">Générer un nouveau code de sécurité</button>
        </form>

        <?php if (isset($message_succes)): ?>
            <div class="message-succes"><?= htmlspecialchars($message_succes) ?></div>
        <?php endif; ?>

        <!-- Affichage des parrainages -->
        <h2>Liste des parrainages reçus</h2>
        <table>
            <thead>
                <tr>
                    <th>Nom de l'électeur</th>
                    <th>Prénom de l'électeur</th>
                    <th>Numéro Électeur</th>
                    <th>Date de parrainage</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($parrainages)) {
                    foreach ($parrainages as $parrainage) {
                        echo "<tr>
                                <td>" . htmlspecialchars($parrainage['nom_electeur']) . "</td>
                                <td>" . htmlspecialchars($parrainage['prenom_electeur']) . "</td>
                                <td>" . htmlspecialchars($parrainage['numero_electeur']) . "</td>
                                <td>" . htmlspecialchars($parrainage['date_parrainage']) . "</td>
                                <td>" . htmlspecialchars($parrainage['statut']) . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Aucun parrainage trouvé.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Statistiques des parrainages -->
        <h2>Statistiques des parrainages</h2>
        <p>Nombre total de parrainages : <?= count($parrainages) ?></p>
    </div>
</body>
</html>
