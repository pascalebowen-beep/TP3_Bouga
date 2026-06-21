<?php
require_once 'config/database.php';
require_once 'classes/Produit.php';

if (isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $salleManager = new Produit($db);

    $salleManager->delete($_GET['id']);
}

header("Location: index.php");
exit();
?>