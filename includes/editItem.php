<?php

// Buffer output to prevent accidental HTML/warnings from breaking JSON responses
ob_start();
include 'conf.php';
include 'function.php';
header('Content-Type: application/json; charset=utf-8');

$data = array('success' => false, 'items' => array(), 'message' => 'No action');
$sql_prepare = '';
$result_sql = null;

// Ensure we have a session user id
$id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
if ($id === null) {
    // Clean any buffered output and return JSON error
    ob_end_clean();
    echo json_encode(array('success' => false, 'items' => array(), 'message' => 'not_logged'));
    if (isset($conn) && $conn instanceof mysqli) $conn->close();
    exit;
}

if (isset($_POST['sendEdit'])) {
    $ajaxVariable = $_POST['sendEdit'];
    switch ($ajaxVariable) {
        case 'all':
            $sql_prepare = "SELECT * FROM articles WHERE user_id = '" . $conn->real_escape_string($id) . "'";
            break;
        case 'shoes':
            $sql_prepare = "SELECT * FROM shoes WHERE user_id = '" . $conn->real_escape_string($id) . "'";
            break;
        case 'shirts':
            $sql_prepare = "SELECT * FROM shirts WHERE user_id = '" . $conn->real_escape_string($id) . "'";
            break;
        case 'pants':
            $sql_prepare = "SELECT * FROM pants WHERE user_id = '" . $conn->real_escape_string($id) . "'";
            break;
        case 'formal':
            $sql_prepare = "SELECT * FROM formal_clothes WHERE user_id = '" . $conn->real_escape_string($id) . "'";
            break;
        default:
            $data = array('success' => false, 'items' => array(), 'message' => 'invalid_option');
            // return later
            $sql_prepare = '';
            break;
    }

    if (!empty($sql_prepare)) {
        $result_sql = $conn->query($sql_prepare);
        if ($result_sql && $result_sql->num_rows > 0) {
            $items = array();
            while($row = $result_sql->fetch_assoc()) {
                $items[] = $row;
            }
            $data = array('success' => true, 'items' => $items, 'message' => 'ok');
        } else {
            // return empty list but success
            $data = array('success' => true, 'items' => array(), 'message' => 'no_items');
        }
    }
} else {
    $data = array('success' => false, 'items' => array(), 'message' => 'missing_parameter');
}

// Clean any previous output and return JSON
ob_end_clean();
echo json_encode($data);
if (isset($conn) && $conn instanceof mysqli) $conn->close();
?>

