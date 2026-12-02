<?php
// Repuestos (sección del menú de Fera Motors)
// Campos de la tabla Piezas del DER: Nombre, Marca, Modelo, Stock, Precio
$piezas = [
    ["nombre" => "Filtro de aceite",                "marca" => "Toyota", "modelo" => "Corolla", "stock" => 42, "precio" => 18500],
    ["nombre" => "Filtro de aire",                  "marca" => "Toyota", "modelo" => "Corolla", "stock" => 30, "precio" => 27000],
    ["nombre" => "Pastillas de freno delanteras",   "marca" => "Toyota", "modelo" => "Corolla", "stock" => 15, "precio" => 92000],
    ["nombre" => "Batería 12V",                     "marca" => "Toyota", "modelo" => "Corolla", "stock" => 5,  "precio" => 185000],
    ["nombre" => "Filtro de aceite",                "marca" => "Toyota", "modelo" => "Yaris",   "stock" => 38, "precio" => 16900],
    ["nombre" => "Bujías (juego x4)",               "marca" => "Toyota", "modelo" => "Yaris",   "stock" => 20, "precio" => 64000],
    ["nombre" => "Limpiaparabrisas (par)",          "marca" => "Toyota", "modelo" => "Yaris",   "stock" => 3,  "precio" => 31000],
    ["nombre" => "Pastillas de freno delanteras",   "marca" => "Toyota", "modelo" => "Yaris",   "stock" => 12, "precio" => 84000],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repuestos - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="pagina-titulo">
        <h1>REPUESTOS</h1>
        <p>Piezas originales para tu Fera</p>
    </div>

    <div class="pagina-caja">
        <h2>Piezas disponibles</h2>
        <p>Trabajamos con piezas según la marca y el modelo de tu auto. Los precios están en pesos argentinos.</p>

        <div class="tabla-scroll">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Pieza</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Stock</th>
                        <th>Precio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($piezas as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p["nombre"]); ?></td>
                            <td><?php echo htmlspecialchars($p["marca"]); ?></td>
                            <td><?php echo htmlspecialchars($p["modelo"]); ?></td>
                            <td<?php echo $p["stock"] <= 5 ? ' class="stock-bajo"' : ''; ?>><?php echo $p["stock"]; ?></td>
                            <td>$<?php echo number_format($p["precio"], 0, ",", "."); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pagina-aviso">Las piezas con poco stock aparecen en rojo. Consultá disponibilidad en tu concesionario.</div>
        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>