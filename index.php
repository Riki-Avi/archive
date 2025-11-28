<?php
require_once 'helper/ConfigFactory.php';

$factory = new ConfigFactory();
$conn = $factory->getConnection();
$mysqli = $conn->getConnection();
$resultado = $mysqli->query("SELECT * FROM UPLOADS ORDER BY id DESC");
$registros = [];
while ($fila = $resultado->fetch_assoc()) {
    $registros[] = $fila;
}
?>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="public/main.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archi</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body>
<div class="main-container">
    <div id="input-place">
        <div id="main-box" contenteditable="true">

        </div>
        <button id="guardar">
            Guardar
        </button>
    </div>
    <div id="registros-guardados">
        <h2>Guardados:</h2>

        <?php foreach($registros as $registro): ?>
            <div class="registro-item">
                <div class="contenido">
                    <p><?php echo $registro['texto']; ?></p>

                    <?php
                    // Mostrar imágenes si hay
                    if (!empty($registro['ruta_imagen'])) {
                        $rutas = explode(',', $registro['ruta_imagen']);
                        foreach($rutas as $ruta) {
                            echo '<img src="' . $ruta . '" style="max-width: 200px;">';
                        }
                    }
                    ?>
                </div>

                <div class="botones">
                    <button class="copiar-texto" data-id="<?php echo $registro['id']; ?>">Copiar Texto</button>
                    <button class="copiar-imagen" data-id="<?php echo $registro['id']; ?>">Copiar Imagen</button>
                    <button class="eliminar" data-id="<?php echo $registro['id']; ?>">Eliminar</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>



</div>
</body>
<script>
    // Botón Guardar
    document.getElementById('guardar').addEventListener('click', function() {
        let contenido = document.getElementById('main-box');
        let imagenes = contenido.querySelectorAll('img');

        // Crear array con las imágenes en base64
        let imagenesBase64 = [];
        imagenes.forEach(function(img) {
            imagenesBase64.push(img.src);
        });

        // Obtener el texto
        let textoSolo = contenido.innerText;

        // Enviar a PHP con fetch
        fetch('guardar.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'texto=' + encodeURIComponent(textoSolo) + '&imagenes=' + encodeURIComponent(JSON.stringify(imagenesBase64))
        })
            .then(response => response.text())
            .then(data => {
                console.log('Respuesta de PHP:', data);
                // Recargar página para mostrar el nuevo registro
                location.reload();
            });
    });

    // Botón Copiar Texto
    document.querySelectorAll('.copiar-texto').forEach(function(boton) {
        boton.addEventListener('click', function() {
            let registroItem = this.closest('.registro-item');
            let contenido = registroItem.querySelector('.contenido');
            let texto = contenido.innerText;

            navigator.clipboard.writeText(texto);
            alert('Texto copiado!');
        });
    });

    // Botón Copiar Imagen
    document.querySelectorAll('.copiar-imagen').forEach(function(boton) {
        boton.addEventListener('click', async function() {
            let registroItem = this.closest('.registro-item');
            let contenido = registroItem.querySelector('.contenido');

            // Convertir HTML a imagen
            const canvas = await html2canvas(contenido);

            // Convertir canvas a blob
            canvas.toBlob(async function(blob) {
                try {
                    await navigator.clipboard.write([
                        new ClipboardItem({ 'image/png': blob })
                    ]);
                    alert('Copiado como imagen!');
                } catch (err) {
                    alert('Error al copiar: ' + err);
                }
            });
        });
    });

    // Botón Eliminar
    document.querySelectorAll('.eliminar').forEach(function(boton) {
        boton.addEventListener('click', function() {
            if (confirm('¿Seguro que querés eliminar este registro?')) {
                let id = this.getAttribute('data-id');

                fetch('eliminar.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id
                })
                    .then(response => response.text())
                    .then(data => {
                        console.log('Eliminado:', data);
                        location.reload();
                    });
            }
        });
    });
</script>