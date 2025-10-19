<?php
include 'conf.php';
header('Content-Type: application/json');
$mensaje = '';
if (isset($_POST['SelectTypeOfArticle'])) {
$select = $conn->real_escape_string($_POST['SelectTypeOfArticle']);

	switch ($select) {
		case 'shoes':
		$sql = "SELECT * FROM shoes";
		break;

		case 'shirts':
		$sql = "SELECT * FROM shirts";
		break;

		case 'pants':
		$sql = "SELECT * FROM pants";
		break;

		case 'formal':
		$sql = "SELECT * FROM formal_clothes";
		break;
		
		default:
		$mensaje = 'error';			
		break;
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