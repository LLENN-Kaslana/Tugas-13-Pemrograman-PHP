<?php
require_once 'app/models/Product.php';

class ProductController {
    private $product;

    public function __construct($db) {
        $this->product = new Product($db);
    }

    public function render() {
        $page = $_GET['page'] ?? 'dashboard';
        $stmt = $this->product->read();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($page == 'analytics') {
            include 'app/views/admin/analytics.php';
        } else {
            include 'app/views/admin/dashboard.php';
        }
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $this->product->update($id, $_POST['name'], $_POST['category'], $_POST['price'], $_POST['stock']);
            } else {
                $this->product->create($_POST['name'], $_POST['category'], $_POST['price'], $_POST['stock']);
            }
            header("Location: index.php?page=dashboard");
            exit();
        }
    }

    public function destroy($id) {
        $this->product->delete($id);
        header("Location: index.php?page=dashboard");
        exit();
    }
}