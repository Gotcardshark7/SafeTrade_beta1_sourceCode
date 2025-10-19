<?php
include 'conf.php';
include 'function.php';
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$mensaje = '';
$response = array();

if (isset($_POST['imgUSer'])) {
    $userId = $_SESSION['user_id'];
    $imgUSer = real_escape_string($_POST['imgUSer']);
    
    // Actualizar la imagen del usuario
    $sqlInsert = "UPDATE user SET image = '$imgUSer' WHERE id = '$userId'";
    
    if ($conn->query($sqlInsert) === TRUE) {
        // Selecciona la imagen actualizada
        $sqlPrepare = "SELECT image FROM user WHERE id = '$userId'"; 
        $result = $conn->query($sqlPrepare);
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $response['response'] = $row['image'];
        } else {
            $response['response'] = 'No image found';
        }
    } else {
        $response['response'] = 'Error updating image: ' . $conn->error;
    }
} else {
    $mensaje = 'You must select an image'; 
    $response['response'] = $mensaje;
}

echo json_encode($response);
$conn->close();
?>
