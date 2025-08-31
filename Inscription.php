<?php
include 'config.php'; // Fichier de connexion à la base de données

// Établir la connexion à la base de données
$conn = getDbConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $date_naissance = $_POST['date_naissance'];
    $numero_carte_identite = htmlspecialchars($_POST['numero_carte_identite']);
    $numero_electeur = htmlspecialchars($_POST['numero_electeur']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $Telephone = htmlspecialchars($_POST['Telephone']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Vérifier si l'électeur existe déjà
    $check = $conn->prepare("SELECT * FROM electeurs WHERE numero_electeur = ?");
    $check->execute([$numero_electeur]);
    
    if ($check->rowCount() > 0) {
        echo "<p>Ce numéro d'électeur est déjà utilisé !</p>";
    } else {
        // Insertion de l'électeur dans la base de données
        $sql = "INSERT INTO electeurs (nom, prenom, date_naissance, numero_carte_identite, numero_electeur, email, Telephone, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute([$nom, $prenom, $date_naissance, $numero_carte_identite, $numero_electeur, $email, $Telephone, $password])) {
            echo "<p>Inscription réussie !</p>";
            header("refresh:3;url=login.php");
            exit();
        } else {
            echo "<p>Erreur lors de l'inscription.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Électeur</title>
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

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="date"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 16px;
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
    </style>
</head>
<body>
    <header>
        <img src="senegal.svg" alt="Logo">
        <h1>Inscription Électeur</h1>
    </header>
    <div class="container">
        <h2>Inscription</h2>
        <form method="post">
            <input type="text" name="nom" placeholder="Nom" required>
            <input type="text" name="prenom" placeholder="Prénom" required>
            <input type="date" name="date_naissance" placeholder="Date de Naissance" required>
            <input type="text" name="numero_carte_identite" placeholder="Numéro Carte d'Identité" required>
            <input type="text" name="numero_electeur" placeholder="Numéro Électeur" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="Telephone" placeholder="Téléphone" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">S'inscrire</button>
        </form>
    </div>
</body>
</html>