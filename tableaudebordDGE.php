<?php 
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

// Requête SQL pour récupérer les électeurs
$sqlElecteurs = "SELECT id, nom, prenom, date_naissance, numero_carte_identite, numero_electeur FROM electeurs";
$stmtElecteurs = $conn->prepare($sqlElecteurs);

// Requête SQL pour récupérer les candidats
$sqlCandidats = "SELECT id, nom, prenom, date_naissance, numero_cin, numero_electeur FROM candidats";
$stmtCandidats = $conn->prepare($sqlCandidats);

// Requête SQL pour récupérer les périodes de parrainage
$sqlPeriodesParrainage = "SELECT id, date_debut, date_fin, statut FROM periodes_parrainage WHERE statut = 'actif'"; 
$stmtPeriodesParrainage = $conn->prepare($sqlPeriodesParrainage);

// Exécution des requêtes
$stmtElecteurs->execute();
$stmtCandidats->execute();
$stmtPeriodesParrainage->execute();

// Récupérer les résultats sous forme de tableau associatif
$electeurs = $stmtElecteurs->fetchAll(PDO::FETCH_ASSOC);
$candidats = $stmtCandidats->fetchAll(PDO::FETCH_ASSOC);
$periodesParrainage = $stmtPeriodesParrainage->fetchAll(PDO::FETCH_ASSOC);

// Vérifier si des résultats ont été retournés pour les électeurs
if (empty($electeurs)) {
    echo json_encode(["error" => "Aucun électeur trouvé"]);
}

// Vérifier si des résultats ont été retournés pour les candidats
if (empty($candidats)) {
    echo json_encode(["error" => "Aucun candidat trouvé"]);
}


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord DGE</title>
    <style>
        /* Style global */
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

        /* Tableau de bord */
        .container {
            display: flex;
            justify-content: space-between;
            margin: 20px;
        }

        /* Menu latéral */
        .sidebar {
            width: 250px;
            background-color: #2f3b42;
            padding: 15px;
            color: white;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            text-decoration: none;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .sidebar a:hover {
            background-color: #28a745;
        }

        /* Contenu principal */
        .content {
            flex-grow: 1;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        /* Tableau */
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

        /* Boutons d'action */
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .button-group button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .button-group button:hover {
            background-color: #218838;
        }

        /* Section dynamique */
        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        /* Style pour le champ de recherche */
        .search-box {
            margin-bottom: 20px;
            text-align: right;
        }

        .search-box input {
            padding: 8px;
            font-size: 14px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <!-- En-tête avec le logo du Sénégal -->
    <header>
        <img src="senegal.svg" alt="Logo du Sénégal">
        <h1>Tableau de bord DGE</h1>
    </header>

    <!-- Tableau de bord -->
    <div class="container">
        <!-- Menu latéral -->
        <div class="sidebar">
            <a href="javascript:void(0);" onclick="showSection('electeurs')">Gestion des électeurs</a>
            <a href="javascript:void(0);" onclick="showSection('candidats')">Gestion des candidats</a>
            <a href="javascript:void(0);" onclick="showSection('periode')">Gestion des périodes de parrainage</a>
            <a href="javascript:void(0);" onclick="showSection('suivi')">Suivi des parrainages</a>
            <a href="javascript:void(0);" onclick="showSection('autres')">Autres fonctionnalités</a>
        </div>

        <!-- Contenu principal -->
        <div class="content">
            <!-- Section des électeurs -->
            <div id="electeurs" class="section active">
                <h2>Gestion des électeurs</h2>
                <div class="button-group">
                    <button onclick="window.location.href='importer_fichier.php'">Importer Fichier CSV</button>
                </div>

                <!-- Champ de recherche -->
                <div class="search-box">
                    <input type="text" id="search" placeholder="Rechercher un électeur..." onkeyup="searchElecteurs()">
                </div>
                <h2>Liste des électeurs</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Date de naissance</th>
                            <th>Numéro Carte d'Identité</th>
                            <th>Numéro Électeur</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="electeurs-table">
                        <?php
                        if (!empty($electeurs)) {
                            foreach ($electeurs as $electeur) {
                                echo "<tr>
                                        <td>" . htmlspecialchars($electeur['nom']) . "</td>
                                        <td>" . htmlspecialchars($electeur['prenom']) . "</td>
                                        <td>" . htmlspecialchars($electeur['date_naissance']) . "</td>
                                        <td>" . htmlspecialchars($electeur['numero_carte_identite']) . "</td>
                                        <td>" . htmlspecialchars($electeur['numero_electeur']) . "</td>
                                        <td>
                                        <a href='modifier_electeur.php?id=" . $electeur['id'] . "'><button>Modifier</button></a>
                                        <a href='supprimer_electeur.php?id=" . $electeur['id'] . "' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cet électeur ?\");'><button>Supprimer</button></a>
                                        </td>
                                      </tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Section des candidats -->
            <div id="candidats" class="section">
                <h2>Gestion des candidats</h2>
                <div class="button-group">
                    <button onclick="window.location.href='ajouter_candidat.php'">Ajouter un candidat</button>
                </div>

                <div class="search-box">
                    <input type="text" id="searchCandidat" placeholder="Rechercher un candidat..." onkeyup="searchCandidats()">
                </div>
                <h2>Liste des candidats</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Date de naissance</th>
                            <th>Numéro Carte d'Identité</th>
                            <th>Numéro Électeur</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="candidats-table">
                        <?php
                        if (!empty($candidats)) {
                            foreach ($candidats as $candidat) {
                                echo "<tr>
                                        <td>" . htmlspecialchars($candidat['nom']) . "</td>
                                        <td>" . htmlspecialchars($candidat['prenom']) . "</td>
                                        <td>" . htmlspecialchars($candidat['date_naissance']) . "</td>
                                        <td>" . htmlspecialchars($candidat['numero_cin']) . "</td>
                                        <td>" . htmlspecialchars($candidat['numero_electeur']) . "</td>
                                        <td>
                                        <a href='modifier_candidat.php?id=" . $candidat['id'] . "'><button>Modifier</button></a>
                                        <a href='supprimer_candidat.php?id=" . $candidat['id'] . "' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer ce candidat ?\");'><button>Supprimer</button></a>
                                        </td>
                                      </tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Section des périodes de parrainage -->
            <div id="periode" class="section">
                <h2>Gestion des périodes de parrainage</h2>
                <div class="button-group">
                    <button onclick="window.location.href='ajouter_periode.php'">Ajouter une période</button>
                </div>

                <div class="search-box">
                    <input type="text" id="searchPeriode" placeholder="Rechercher une période..." onkeyup="searchPeriodes()">
                </div>

                
                <table>
                    <thead>
                        <tr>
                            <th>Date de début</th>
                            <th>Date de fin</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="periodes-table">
                        <?php
                        if (!empty($periodesParrainage)) {
                            foreach ($periodesParrainage as $periode) {
                                echo "<tr>
                                        <td>" . htmlspecialchars($periode['date_debut']) . "</td>
                                        <td>" . htmlspecialchars($periode['date_fin']) . "</td>
                                        <td>" . htmlspecialchars($periode['statut']) . "</td>
                                        <td>
                                        <a href='modifier_periode.php?id=" . $periode['id'] . "'><button>Modifier</button></a>
                                        <a href='supprimer_periode.php?id=" . $periode['id'] . "' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette période ?\");'><button>Supprimer</button></a>
                                        </td>
                                      </tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>


                        <!-- Section du suivi des parrainages -->
            <div id="suivi" class="section">
                <h2>Suivi des parrainages</h2>

                <!-- Champ de recherche -->
                <div class="search-box">
                    <input type="text" id="searchSuivi" placeholder="Rechercher un parrainage..." onkeyup="searchSuivi()">
                </div>

                <table>
                    <thead>
                    <th>Numéro Électeur</th>
                    <th>Numéro CIN du candidat</th> <!-- Nouvelle colonne -->
                    <th>Numéro Électeur du candidat</th> <!-- Nouvelle colonne -->
                    <th>Statut du parrainage</th>
                    <th>Date de parrainage</th>
                    <th>Actions</th>
                    </thead>
                    <tbody id="suivi-table">
                        <?php
                        // Requête pour récupérer les parrainages
                        $sqlParrainages = "SELECT p.id, e.nom AS nom_electeur, e.numero_electeur, 
                        c.nom AS nom_candidat, c.numero_cin, c.numero_electeur AS numero_electeur_candidat, 
                        p.statut, p.date_parrainage 
                        FROM parrainages p
                        JOIN electeurs e ON p.electeur_id = e.id
                        JOIN candidats c ON p.candidat_id = c.id";

                        $stmtParrainages = $conn->prepare($sqlParrainages);
                        $stmtParrainages->execute();
                        $parrainages = $stmtParrainages->fetchAll(PDO::FETCH_ASSOC);

                        if (!empty($parrainages)) {
                            foreach ($parrainages as $parrainage) {
                                echo "<tr>
                                        <td>" . htmlspecialchars($parrainage['numero_electeur']) . "</td>
                                        <td>" . htmlspecialchars($parrainage['numero_cin']) . "</td> <!-- Afficher le numéro CIN -->
                                        <td>" . htmlspecialchars($parrainage['numero_electeur_candidat']) . "</td> <!-- Afficher le numéro électeur du candidat -->
                                        <td>" . htmlspecialchars($parrainage['statut']) . "</td>
                                        <td>" . htmlspecialchars($parrainage['date_parrainage']) . "</td>
                                        <td>
                                            <a href='modifier_parrainage.php?id=" . $parrainage['id'] . "'><button>Modifier</button></a>
                                            <a href='supprimer_parrainage.php?id=" . $parrainage['id'] . "' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer ce parrainage ?\");'><button>Supprimer</button></a>
                                        </td>
                                      </tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>

       
                       

            <!-- Autres sections ici -->

        </div>
    </div>

    

    <script>
        // Fonction pour afficher les sections du tableau de bord
        function showSection(section) {
            var sections = document.querySelectorAll('.section');
            sections.forEach(function(sec) {
                sec.classList.remove('active');
            });
            document.getElementById(section).classList.add('active');
        }

        // Fonction de recherche pour les électeurs
        function searchElecteurs() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById('search');
            filter = input.value.toUpperCase();
            table = document.getElementById('electeurs-table');
            tr = table.getElementsByTagName('tr');
            
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName('td')[0]; // Recherche sur le nom
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }       
            }
        }

        // Fonction de recherche pour les candidats
        function searchCandidats() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById('searchCandidat');
            filter = input.value.toUpperCase();
            table = document.getElementById('candidats-table');
            tr = table.getElementsByTagName('tr');
            
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName('td')[0]; // Recherche sur le nom
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }       
            }
        }

        function searchPeriodes() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById('searchPeriode');
    filter = input.value.toUpperCase();
    table = document.getElementById('periodes-table');
    tr = table.getElementsByTagName('tr');

    for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName('td');
        if (td) {
            txtValue = "";
            for (var j = 0; j < td.length; j++) {
                txtValue += td[j].textContent || td[j].innerText;
            }
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

function searchSuivi() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById('searchSuivi');
    filter = input.value.toUpperCase();
    table = document.getElementById('suivi-table');
    tr = table.getElementsByTagName('tr');

    for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName('td');
        if (td) {
            txtValue = "";
            for (var j = 0; j < td.length; j++) {
                txtValue += td[j].textContent || td[j].innerText;
            }
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}
    </script>
</body>
</html>
