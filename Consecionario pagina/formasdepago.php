<?php
// Formas de pago (sección del menú de Fera Motors)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formas de pago - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="pagina-titulo">
        <h1>FORMAS DE PAGO</h1>
        <p>Elegí cómo querés pagar tu Fera</p>
    </div>

    <div class="pagina-caja">
        <h2>Medios disponibles</h2>
        <ul>
            <li><strong>Débito:</strong> el importe se descuenta en el momento.</li>
            <li><strong>Crédito:</strong> pagá en cuotas con tu tarjeta.</li>
            <li><strong>Efectivo:</strong> abonás directamente en el concesionario.</li>
        </ul>
        <p>La forma de pago elegida queda registrada en tu compra junto con el total.</p>
        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>