<?php
// Inclure la configuration pour la connexion à la base de données
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $nom = $_POST['nom'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];

    // Préparation de la requête d'insertion
    $sql = "INSERT INTO periodes (nom, date_debut, date_fin) VALUES ('$nom', '$date_debut', '$date_fin')";

    if ($connection->query($sql) === TRUE) {
        echo "Nouvelle période ajoutée avec succès.";
        header('Location: index.php'); // Redirection vers la page d'accueil ou de gestion des périodes
        exit;
    } else {
        echo "Erreur : " . $sql . "<br>" . $connection->error;
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une période de parrainage</title>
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
        <h1>Ajouter une période de parrainage</h1>
    </header>

    <div class="container">
        <form method="POST" action="ajouter_periode.php">
            <label for="nom">Nom de la période :</label>
            <input type="text" name="nom" id="nom" required>

            <label for="date_debut">Date de début :</label>
            <input type="date" name="date_debut" id="date_debut" required>

            <label for="date_fin">Date de fin :</label>
            <input type="date" name="date_fin" id="date_fin" required>

            <button type="submit">Ajouter la période</button>
        </form>
    </div>
</body>
</html>
