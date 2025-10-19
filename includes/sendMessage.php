<?php
include 'conf.php';
include 'function.php';
header('Content-Type: application/json');
// simple logging helper
function sm_log($msg) {
    $f = __DIR__ . '/sendMessage.log';
    $time = date('Y-m-d H:i:s');
    file_put_contents($f, "[$time] $msg\n", FILE_APPEND | LOCK_EX);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['commentary']) && isset($_POST['id'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["success" => false, "message" => "user not found"]);
        exit;
    }

    $message = trim($_POST['commentary']);
    $productId = trim($_POST['id']);

    if ($message === '' || $productId === '') {
        echo json_encode(["success" => false, "message" => "Check if the fields are empty"]);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    // Prepared statement para insertar
    $stmt = $conn->prepare("INSERT INTO comments (product_id, user_id, comment) VALUES (?, ?, ?)");
    if (!$stmt) {
        error_log('Prepare failed: ' . $conn->error);
        echo json_encode(["success" => false, "message" => "DB prepare error"]);
        exit;
    }
    $stmt->bind_param('iis', $productId, $user_id, $message);
    if ($stmt->execute()) {
        $newId = $stmt->insert_id;
        $stmt->close();
        sm_log("Inserted comment id=$newId product=$productId user=$user_id");
        // Intentar recuperar comentario insertado (prepared)
        $stmt2 = $conn->prepare("SELECT c.comentary_Id AS id, c.comment, c.product_id, c.user_id, u.user_name, c.created_at FROM comments c LEFT JOIN user u ON c.user_id = u.id WHERE c.comentary_Id = ? LIMIT 1");
        if ($stmt2) {
            $stmt2->bind_param('i', $newId);
            if ($stmt2->execute()) {
                $res = $stmt2->get_result();
                if ($res && $res->num_rows > 0) {
                    $row = $res->fetch_assoc();
                    sm_log("Fetched inserted comment id={$row['id']} for product={$row['product_id']}");
                    echo json_encode(["success" => true, "comment" => $row]);
                    $stmt2->close();
                    exit;
                }
            }
            // cierre y seguir a fallback
            sm_log("Unable to fetch inserted comment id=$newId via SELECT, using fallback");
            $stmt2->close();
        }

        // Fallback: si no se pudo recuperar con SELECT, construir un objeto comment con los datos conocidos
        $username = 'Anonymous';
        $userIdInt = intval($user_id);
        $resName = $conn->query("SELECT user_name FROM user WHERE id = $userIdInt LIMIT 1");
        if ($resName && $resName->num_rows > 0) {
            $rname = $resName->fetch_assoc();
            $username = $rname['user_name'] ?? 'Anonymous';
        }
        $row = [
            'id' => $newId,
            'comment' => $message,
            'product_id' => $productId,
            'user_id' => $user_id,
            'user_name' => $username,
            'created_at' => date('Y-m-d H:i:s')
        ];
        sm_log("Returning fallback comment id=$newId product=$productId user_name=$username");
        echo json_encode(["success" => true, "comment" => $row]);
        exit;
    } else {
        error_log("Error executing insert: " . $stmt->error);
        echo json_encode(["success" => false, "message" => "Insert failed"]);
        $stmt->close();
        exit;
    }

} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}
?>
