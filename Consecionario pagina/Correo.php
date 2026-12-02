<?php
// Correo (sección del menú de Fera Motors)
include 'php/sucursales.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="pagina-titulo">
        <h1>CORREO</h1>
        <p>Escribinos por correo electrónico</p>
    </div>

    <div class="pagina-caja">
        <h2>Atención por mail</h2>
        <p>Cada concesionario tiene su propio correo para recibir tus consultas. Hacé clic en la dirección para escribirnos.</p>

        <?php foreach ($sucursales as $s): ?>
            <div class="sucursal">
                <h3><?php echo htmlspecialchars($s["nombre"]); ?></h3>
                <p><strong>Correo:</strong> <a href="mailto:<?php echo htmlspecialchars($s["correo"]); ?>"><?php echo htmlspecialchars($s["correo"]); ?></a></p>
            </div>
        <?php endforeach; ?>

        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>