<?php
include 'conf.php';
include 'function.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (!isLoggedIn()) {
    $response['message'] = 'Not authenticated';
    echo json_encode($response);
    exit;
}

$user_id = $_SESSION['user_id'];

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    $response['message'] = 'Invalid id';
    echo json_encode($response);
    exit;
}

$id = (int)$_POST['id'];

// Fetch article to ensure it belongs to user and delete file if exists
$stmt = $conn->prepare('SELECT image FROM articles WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows === 1) {
    $row = $res->fetch_assoc();
    $image = $row['image'];
    $stmt->close();

    $del = $conn->prepare('DELETE FROM articles WHERE id = ? AND user_id = ?');
    $del->bind_param('ii', $id, $user_id);
    if ($del->execute()) {
        $response['success'] = true;
        $response['message'] = 'Article deleted';
        // remove image file if exists
        if (!empty($image)) {
            $path = __DIR__ . '/../img/' . $image;
            if (file_exists($path)) @unlink($path);
        }
    } else {
        $response['message'] = 'DB delete failed';
    }
    $del->close();
} else {
    $response['message'] = 'Article not found or permission denied';
}

echo json_encode($response);
$conn->close();

?>
