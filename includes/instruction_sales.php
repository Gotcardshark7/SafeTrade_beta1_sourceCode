<?php
// Prevent HTML error output that breaks JSON parsing
ini_set('display_errors', '0');
error_reporting(E_ALL);
ob_start();

include 'function.php';
include 'conf.php';

header('Content-Type: application/json');

// early log to detect execution and request info
sales_log('instruction_sales.php started');
sales_log('Request method: ' . ($_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN'));
sales_log('POST keys: ' . implode(', ', array_keys($_POST ?? [])));
sales_log('FILES keys: ' . implode(', ', array_keys($_FILES ?? [])));

// Check DB connection object
if (!isset($conn) || !($conn instanceof mysqli)) {
    sales_log('DB connection not set or invalid.');
    echo json_encode(['success' => false, 'messages' => ['Database connection error.']]);
    if (isset($buffer) && !empty($buffer)) {
        @file_put_contents(__DIR__ . '/instruction_sales.log', "[".date('Y-m-d H:i:s')."] Buffer at DB error: ".trim(strip_tags($buffer)).PHP_EOL, FILE_APPEND);
    }
    exit;
}
if ($conn->connect_error) {
    sales_log('DB connect_error: ' . $conn->connect_error);
    echo json_encode(['success' => false, 'messages' => ['Database connection failed: ' . $conn->connect_error]]);
    exit;
}

$response = [
    'success' => false,
    'messages' => [],
    'file' => null,
];

// simple logger
function sales_log($msg) {
    $logfile = __DIR__ . '/instruction_sales.log';
    $time = date('Y-m-d H:i:s');
    @file_put_contents($logfile, "[$time] " . $msg . PHP_EOL, FILE_APPEND);
}

// error capture to log fatal errors
set_error_handler(function($errno, $errstr, $errfile, $errline){
    $msg = "PHP ERROR [$errno] $errstr in $errfile on line $errline";
    sales_log($msg);
    // Let normal error handler continue
    return false;
});

register_shutdown_function(function(){
    $err = error_get_last();
    if ($err && ($err['type'] & (E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR))) {
        sales_log('Shutdown fatal error: ' . json_encode($err));
        // return a JSON error if headers not sent
        if (!headers_sent()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'messages' => ['Fatal error occurred. Check server log.']]);
        }
    }
});

// Validar que todos los campos requeridos estén presentes
$requiredFields = ['model', 'brand', 'size', 'price', 'description_Article', 'description'];
foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || trim((string)$_POST[$field]) === '') {
        $response['messages'][] = "Falta el campo: $field";
        echo json_encode($response);
        exit;
    }
}
// El campo 'select' en el handler puede venir como 'operator' desde el formulario
if (( !isset($_POST['select']) || trim((string)$_POST['select']) === '' ) && ( !isset($_POST['operator']) || trim((string)$_POST['operator']) === '' )) {
    $response['messages'][] = "Falta el campo: select/operator";
    echo json_encode($response);
    exit;
}

// Obtener datos del formulario
$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? null;
$select = '';
if (isset($_POST['select']) && trim((string)$_POST['select']) !== '') {
    $select = $conn->real_escape_string($_POST['select']);
} elseif (isset($_POST['operator']) && trim((string)$_POST['operator']) !== '') {
    $select = $conn->real_escape_string($_POST['operator']);
}
$model = $conn->real_escape_string($_POST['model']);
$brand = $conn->real_escape_string($_POST['brand']);
$size = $conn->real_escape_string($_POST['size']);
$price = $conn->real_escape_string($_POST['price']);
$descriptionArticle = $conn->real_escape_string($_POST['description_Article']);
$description = $conn->real_escape_string($_POST['description']);

// Validar sesión
if (!$user_id || !$user_name) {
    $response['messages'][] = "Sesión no iniciada correctamente.";
    echo json_encode($response);
    exit;
}

// Preparar carpeta de uploads (usaremos la carpeta img/ para compatibilidad con el frontend)
$uploadDir = __DIR__ . '/../img/';
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        $response['messages'][] = 'No se pudo crear la carpeta de uploads.';
        echo json_encode($response);
        exit;
    }
}

// Procesar imagen si se envió (acepta tanto 'image' como 'imgFdb')
$newImageName = '';
$fileKey = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $fileKey = 'image';
} elseif (isset($_FILES['imgFdb']) && $_FILES['imgFdb']['error'] === 0) {
    $fileKey = 'imgFdb';
}

    if ($fileKey) {
    $imageTmp = $_FILES[$fileKey]['tmp_name'];
    $image = $_FILES[$fileKey]['name'];
        sales_log("Found upload key $fileKey with original name: $image");
    $imageExt = pathinfo($image, PATHINFO_EXTENSION);
    $imageBase = pathinfo($image, PATHINFO_FILENAME);
    $rand = rand(1000, 99999);
    $newImageName = $imageBase . $rand . '.' . $imageExt;
    $uploadPath = $uploadDir . $newImageName;

    $check = @getimagesize($imageTmp);
    if ($check !== false) {
        if (is_uploaded_file($imageTmp) && move_uploaded_file($imageTmp, $uploadPath)) {
            $response['messages'][] = "Imagen subida correctamente.";
            $response['file'] = $newImageName;
            sales_log("Moved uploaded image to $uploadPath");
        } else {
            $response['messages'][] = "Error al mover la imagen.";
            sales_log("Failed move_uploaded_file from $imageTmp to $uploadPath");
        }
    } else {
        $response['messages'][] = "El archivo no es una imagen válida.";
    }
} else {
    $response['messages'][] = "No se subió ninguna imagen.";
}

// Insertar en la base de datos
// Map textual category to integer ID for type_article (database expects integer)
$categoryMap = [
    'shoes' => 1,
    'shirts' => 2,
    'pants' => 3,
    'formal' => 4,
];
$type_article = 0; // default/fallback
if ($select !== '') {
    $lower = strtolower($select);
    if (isset($categoryMap[$lower])) {
        $type_article = $categoryMap[$lower];
    } elseif (is_numeric($select)) {
        $type_article = (int)$select;
    }
}

$sql = "INSERT INTO articles (model, brand, size, image, price, description_card, description, user_id, user_name, type_article) VALUES ('" . $model . "', '" . $brand . "', '" . $size . "', '" . $conn->real_escape_string($newImageName) . "', '" . $price . "', '" . $descriptionArticle . "', '" . $description . "', '" . $user_id . "', '" . $conn->real_escape_string($user_name) . "', " . intval($type_article) . ")";

if ($conn->query($sql) === TRUE) {
    $response['success'] = true;
    $response['messages'][] = "Artículo creado exitosamente.";
    sales_log("DB insert ok for article: " . $conn->insert_id . " file: " . $response['file']);
} else {
    $response['messages'][] = "Error en la base de datos: " . $conn->error;
    sales_log("DB insert failed: " . $conn->error . " SQL: " . $sql);
    // if file was moved but DB failed, try to remove file to avoid orphan
    if (!empty($response['file'])) {
        $maybe = $uploadDir . $response['file'];
        if (file_exists($maybe)) {
            @unlink($maybe);
            sales_log("Removed orphan file: $maybe");
        }
    }
}

$buffer = '';
if (ob_get_length() !== false) {
    $buffer = ob_get_clean();
}
if (!empty($buffer)) {
    // remove tags for safety in log
    $bufsafe = trim(strip_tags($buffer));
    sales_log("Buffered output before JSON: " . $bufsafe);
}

// Add temporary debug log field with last lines
$logfile = __DIR__ . '/instruction_sales.log';
$debugLines = [];
if (file_exists($logfile)) {
    $lines = @file($logfile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
        $debugLines = array_slice($lines, -100);
    }
}
$response['debug_log'] = $debugLines;

echo json_encode($response);
$conn->close();
?>
