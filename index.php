<?php
require_once 'config/database.php';
require_once 'classes/Produit.php';

$database = new Database();
$db = $database->getConnection();
$salleManager = new Produit($db);

$stmt = $salleManager->readAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Salles - Pascal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Application Web de Réservation de Salles</h1>
        <p>Étudiant : <strong>BOUGHANIST Pascal</strong></p>
        <a href="ajouter.php" class="btn">Ajouter une nouvelle salle</a>
        
        <table>
            <thead>
                <tr>
                    <th>Nom de la salle</th>
                    <th>Description / Équipements</th>
                    <th>Capacité maximale</th>
                    <th>Action</th>
                </tr>
            </thead>
           <tbody id="reservations-body">
                <tr>
                    <td colspan="4" style="text-align: center; font-style: italic; color: #666;">
                        Chargement des salles en cours...
                    </td>
                </tr>
            </tbody> 
        </table>
    </div>
<script src="app.js"></script>
</body>
</html></body>
</html>