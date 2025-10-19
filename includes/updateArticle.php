<?php
include 'conf.php';
include 'function.php';
header('Content-Type: application/json');

$response = ['success' => false, 'messages' => []];

if (!isLoggedIn()) { echo json_encode($response); exit; }

$user_id = $_SESSION['user_id'];

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    $response['messages'][] = 'Invalid id';
    echo json_encode($response); exit;
}
$id = (int)$_POST['id'];

// Fetch to validate ownership
$stmt = $conn->prepare('SELECT image FROM articles WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    $response['messages'][] = 'Article not found or permission denied';
    echo json_encode($response); exit;
}
$row = $res->fetch_assoc();
$oldImage = $row['image'];
$stmt->close();

$model = $conn->real_escape_string($_POST['model'] ?? '');
$brand = $conn->real_escape_string($_POST['brand'] ?? '');
$size = $conn->real_escape_string($_POST['size'] ?? '');
$price = $conn->real_escape_string($_POST['price'] ?? '');
$description = $conn->real_escape_string($_POST['description_Article'] ?? '');

// handle optional image upload
$newImage = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $image = $_FILES['image']['name'];
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $base = pathinfo($image, PATHINFO_FILENAME);
    $rand = rand(1000,99999);
    $newImage = $base . $rand . '.' . $ext;
    $uploadPath = __DIR__ . '/../img/' . $newImage;
    if (is_uploaded_file($_FILES['image']['tmp_name']) && move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
        // remove old image
        if (!empty($oldImage)) { $oldPath = __DIR__ . '/../img/' . $oldImage; if (file_exists($oldPath)) @unlink($oldPath); }
    } else {
        $response['messages'][] = 'Image upload failed';
    }
}

// Build update query
$parts = [];
if ($model !== '') $parts[] = "model='" . $model . "'";
if ($brand !== '') $parts[] = "brand='" . $brand . "'";
if ($size !== '') $parts[] = "size='" . $size . "'";
if ($price !== '') $parts[] = "price='" . $price . "'";
if ($description !== '') $parts[] = "description='" . $description . "'";
if ($newImage !== '') $parts[] = "image='" . $conn->real_escape_string($newImage) . "'";

if (empty($parts)) {
    $response['messages'][] = 'Nothing to update';
    echo json_encode($response); exit;
}

$sql = 'UPDATE articles SET ' . implode(',', $parts) . ' WHERE id = ' . $id . ' AND user_id = ' . $user_id;
if ($conn->query($sql) === TRUE) {
    $response['success'] = true;
    $response['messages'][] = 'Article updated';
} else {
    $response['messages'][] = 'DB error: ' . $conn->error;
}

echo json_encode($response);
$conn->close();

?>
