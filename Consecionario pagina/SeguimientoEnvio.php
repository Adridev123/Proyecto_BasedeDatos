<?php
// Seguimiento de envío (sección del menú de Fera Motors)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de envío - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="pagina-titulo">
        <h1>SEGUIMIENTO DE ENVÍO</h1>
        <p>Seguí el recorrido de tu compra</p>
    </div>

    <div class="pagina-caja">
        <h2>Estados posibles</h2>
        <ul>
            <li><strong>En viaje:</strong> tu compra ya salió del concesionario.</li>
            <li><strong>Atrasado:</strong> el envío está demorado.</li>
            <li><strong>Entregado:</strong> tu compra llegó a destino.</li>
            <li><strong>Cancelado:</strong> el envío fue cancelado.</li>
        </ul>
        <p>Cada envío informa su fecha de salida, su fecha de llegada y su costo.</p>
        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>