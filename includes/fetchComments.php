<?php
include 'conf.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['product_id'])) {
    $productId = $_GET['product_id'];
    if (!ctype_digit((string)$productId)) {
        echo json_encode(["success" => false, "message" => "Invalid product_id"]);
        exit;
    }
    $productIdInt = (int)$productId;

    $stmt = $conn->prepare("SELECT c.comentary_Id AS id, c.comment, c.product_id, c.user_id, u.user_name, c.created_at FROM comments c LEFT JOIN user u ON c.user_id = u.id WHERE c.product_id = ? ORDER BY c.comentary_Id DESC");
    if (!$stmt) {
        echo json_encode(["success" => false, "message" => "DB prepare error"]);
        exit;
    }
    $stmt->bind_param('i', $productIdInt);
    $stmt->execute();
    $res = $stmt->get_result();
    $out = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $out[] = $row;
        }
        echo json_encode(["success" => true, "comments" => $out]);
        $stmt->close();
        exit;
    } else {
        echo json_encode(["success" => false, "message" => "SQL error"]);
        $stmt->close();
        exit;
    }
} else {
    echo json_encode(["success" => false, "message" => "Missing product_id"]);
    exit;
}

?>
