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
$data = json_decode(file_get_contents("php://input"));
$user_id = $_SESSION['user_id'];

if(isset($data->shipping_address)) {
    $db->beginTransaction();
    try {
        $cart = $db->prepare("SELECT c.product_id, c.quantity, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
        $cart->execute([$user_id]);
        $items = $cart->fetchAll(PDO::FETCH_ASSOC);

        if(count($items) == 0) throw new Exception("Cart is empty");

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));

        $order = $db->prepare("INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (?, ?, ?)");
        $order->execute([$user_id, $total, $data->shipping_address]);
        $order_id = $db->lastInsertId();

        $item_stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach($items as $item) {
            $item_stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
        }

        $db->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);
        $db->commit();

        echo json_encode(['success' => true, 'message' => 'Order placed successfully', 'order_id' => $order_id]);
    } catch(Exception $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Missing shipping address']);
}
?>