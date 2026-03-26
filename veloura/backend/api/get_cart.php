<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit;
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT c.product_id, c.quantity, p.name, p.price, p.image
                      FROM cart c JOIN products p ON c.product_id = p.id
                      WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart_items));

echo json_encode(['success' => true, 'data' => $cart_items, 'total' => $total]);
?>