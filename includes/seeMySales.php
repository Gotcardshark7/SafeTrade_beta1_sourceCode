<?php
include 'conf.php';
include 'function.php';
header('Content-Type: application/json');
$mensaje = '';
$id = $_SESSION['user_id']; 
$sql = '';
$sqlEdit = '';

if (isset($_POST['seeItem'])) {
    $seeItem = $conn->real_escape_string($_POST['seeItem']);
    
    if ($seeItem) {
        $sql = "SELECT * FROM articles WHERE user_id = '$id'";
    }
    else {
        $mensaje = 'you musty select a valid option'; 
    }
    if (!empty($mensaje)) {
        $data = array("mensaje" => $mensaje);
    } else {
        $result = $conn->query($sql);
        
        if ($result) {
            $data = array();
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;  // Agregar cada fila a la respuesta
            }
        } else {
            $mensaje = 'Database query failed';
            $data = array("mensaje" => $mensaje);
        }
    }
} else {
    $mensaje = 'No item selected';
    $data = array("mensaje" => $mensaje);
}

echo json_encode($data);
$conn->close();
?>
