<?php
require_once 'helper/ConfigFactory.php';

$id = $_POST['id'];

$factory = new ConfigFactory();
$conn = $factory->getConnection();
$mysqli = $conn->getConnection();

// Obtener las rutas de las imágenes antes de eliminar
$stmt = $mysqli->prepare("SELECT ruta_imagen FROM UPLOADS WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$registro = $resultado->fetch_assoc();

// Eliminar archivos de imágenes
if (!empty($registro['ruta_imagen'])) {
    $rutas = explode(',', $registro['ruta_imagen']);
    foreach($rutas as $ruta) {
        if (file_exists($ruta)) {
            unlink($ruta); // Elimina el archivo
        }
    }
}

// Eliminar registro de BD
$stmt = $mysqli->prepare("DELETE FROM UPLOADS WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

echo "Eliminado correctamente";

$stmt->close();
?>