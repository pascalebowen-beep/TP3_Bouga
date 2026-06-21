<?php
// api/reservations.php

// 1. En-têtes obligatoires pour le TP (Validation serveur)
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

// 2. Inclusion de tes fichiers existants (on remonte d'un dossier avec ../)
require_once '../config/database.php';
require_once '../classes/produit.php';

// 3. Initialisation de la connexion via tes classes
$database = new Database();
$db = $database->getConnection(); // Assure-toi que c'est bien le nom de ta méthode dans database.php

$produit = new Produit($db);

// 4. Lecture des données via ta fonction existante readAll()
try {
    $stmt = $produit->readAll();
    $num = $stmt->rowCount();

    if($num > 0) {
        $tableauSalles = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // On extrait la ligne pour avoir des variables simples
            extract($row);

            $salle_item = [
                "id" => $id,
                "nom" => $nom,
                "description" => $description,
                "capacite" => $capacite,
                // Si tu as une colonne date ou horaire dans ta table, ajoute-les ici, ex:
                // "date_creation" => $date_creation
            ];

            array_push($tableauSalles, $salle_item);
        }

        // Réponse 200 OK avec les données au format JSON demandé
        http_response_code(200);
        echo json_encode($tableauSalles, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(200);
        echo json_encode([]); // Renvoie un tableau vide si pas de données
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["erreur" => "Impossible de récupérer les données."]);
}