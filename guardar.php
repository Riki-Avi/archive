<?php
require_once 'helper/ConfigFactory.php';

$texto = $_POST['texto'];
$imagenesJSON = $_POST['imagenes'];
$imagenes = json_decode($imagenesJSON, true);

if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

$rutasImagenes = [];

foreach ($imagenes as $imagenBase64) {
    $partes = explode(',', $imagenBase64);

    if (count($partes) == 2) {
        $datos = base64_decode($partes[1]);
        $nombreArchivo = uniqid() . '.png';
        $rutaCompleta = 'uploads/' . $nombreArchivo;

        file_put_contents($rutaCompleta, $datos);
        $rutasImagenes[] = $rutaCompleta;
    }
}

$rutasString = implode(',', $rutasImagenes);

$factory = new ConfigFactory();
$conn = $factory->getConnection();
$mysqli = $conn->getConnection();

$stmt = $mysqli->prepare("INSERT INTO UPLOADS (texto, ruta_imagen) VALUES (?, ?)");
$stmt->bind_param("ss", $texto, $rutasString);
$stmt->execute();

echo "Guardado en BD con ID: " . $mysqli->insert_id;

$stmt->close();
?>