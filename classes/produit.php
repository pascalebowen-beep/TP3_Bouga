<?php
class Produit {
    private $conn;
    private $table_name = "salles";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY date_creation DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create($nom, $description, $capacite) {
        $query = "INSERT INTO " . $this->table_name . " (nom, description, capacite) VALUES (:nom, :description, :capacite)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nom", htmlspecialchars(strip_tags($nom)));
        $stmt->bindParam(":description", htmlspecialchars(strip_tags($description)));
        $stmt->bindParam(":capacite", htmlspecialchars(strip_tags($capacite)));

        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
