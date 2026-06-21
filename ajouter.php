<?php
require_once 'config/database.php';
require_once 'classes/Produit.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['nom']) && !empty($_POST['capacite'])) {
        $database = new Database();
        $db = $database->getConnection();
        $salleManager = new Produit($db);

        if ($salleManager->create($_POST['nom'], $_POST['description'], $_POST['capacite'])) {
            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Salle</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Ajouter une nouvelle salle</h1>
        <form action="ajouter.php" method="POST">
            <div class="form-group">
                <label>Nom de la salle :</label>
                <input type="text" name="nom" placeholder="Ex: Salle Jean Monnet" required>
            </div>

            <div class="form-group">
                <label>Description / Caractéristiques :</label>
                <textarea name="description" placeholder="Ex: Projecteur 4K, Climatisation..."></textarea>
            </div>

            <div class="form-group">
                <label>Capacité (Nombre de places) :</label>
                <input type="number" name="capacite" placeholder="Ex: 30" required>
            </div>

            <button type="submit" class="btn">Enregistrer la salle</button>
            <br><br>
            <a href="index.php" class="back-link">← Retour à la liste</a>
        </form>
    </div>
</body>
</html>