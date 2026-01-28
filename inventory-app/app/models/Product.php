<?php
class Product {
    private $conn;
    private $table = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function show($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $category, $price, $stock) {
        $query = "INSERT INTO " . $this->table . " (name, category, price, stock) VALUES (:name, :category, :price, :stock)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['name'=>$name, 'category'=>$category, 'price'=>$price, 'stock'=>$stock]);
    }

    public function update($id, $name, $category, $price, $stock) {
        $query = "UPDATE " . $this->table . " SET name=:name, category=:category, price=:price, stock=:stock WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['id'=>$id, 'name'=>$name, 'category'=>$category, 'price'=>$price, 'stock'=>$stock]);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['id' => $id]);
    }
}