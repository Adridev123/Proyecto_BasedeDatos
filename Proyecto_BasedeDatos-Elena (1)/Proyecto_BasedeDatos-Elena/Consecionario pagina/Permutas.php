<?php
session_start();
include_once 'php/conexion.php';
include_once 'php/funciones.php';

$logueado = isset($_SESSION["usuario_id"]);
$error = "";

$coches = cochesDisponibles($conexion);
$marcas = consultar($conexion,
    "SELECT m.IDMarca, m.Nombre AS Marca, mo.Nombre AS Modelo
     FROM Marcas m JOIN Modelos mo ON mo.IDModelo = m.IDModelo ORDER BY m.Nombre, mo.Nombre");

// Guardar la permuta: crea el coche usado y la permutación
if ($_SERVER["REQUEST_METHOD"] === "POST" && $logueado) {
    $nuevo     = buscar($coches, "IDCoche", $_POST["coche"] ?? 0);
    $marca     = buscar($marcas, "IDMarca", $_POST["marca"] ?? 0);
    $matricula = trim($_POST["matricula"] ?? "");
    $valor     = (float)($_POST["valor"] ?? 0);

    if (!$nuevo || !$marca || $matricula === "" || strlen($matricula) > 10 || $valor <= 0) {
        $error = "Completá todos los datos (matrícula de hasta 10 caracteres y un valor mayor a 0).";
    } else {
        // El coche usado se guarda en Coches sin concesionario (no es stock de la empresa)
        consultar($conexion, "INSERT INTO Coches (IDMarca, Matricula, Precio) VALUES (?, ?, ?)",
                  "isd", $marca["IDMarca"], $matricula, $valor);
        $idUsado = mysqli_insert_id($conexion);

        $adicional = max(0, $nuevo["Precio"] - $valor);
        consultar($conexion, "INSERT INTO Permutaciones (IDCliente, IDCocheNuevo, IDCocheUsado, MontoAdicional) VALUES (?, ?, ?, ?)",
                  "iiid", idCliente($conexion), $nuevo["IDCoche"], $idUsado, $adicional);
        header("Location: Permutas.php?ok=1");
        exit();
    }
}

$permutas = $logueado ? consultar($conexion,
    "SELECT p.MontoAdicional, mo.Nombre AS Modelo, cn.Matricula AS MatNueva, cu.Matricula AS MatUsada, cu.Precio AS ValorUsado
     FROM Permutaciones p
     JOIN Coches cn   ON cn.IDCoche = p.IDCocheNuevo
     JOIN Marcas m    ON m.IDMarca = cn.IDMarca
     JOIN Modelos mo  ON mo.IDModelo = m.IDModelo
     JOIN Coches cu   ON cu.IDCoche = p.IDCocheUsado
     WHERE p.IDCliente = ? ORDER BY p.IDPermutacion DESC", "i", idCliente($conexion)) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permutá tu usado - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="pagina-titulo">
        <h1>PERMUTÁ TU USADO</h1>
        <p>Entregá tu auto usado como parte de pago</p>
    </div>

    <div class="pagina-caja">
        <h2>Cómo funciona</h2>
        <ul>
            <li>Elegís el coche nuevo que querés llevarte.</li>
            <li>Entregás tu coche usado, que se toma como parte de pago.</li>
            <li>Si hay diferencia de valor, se abona un monto adicional.</li>
        </ul>

        <?php if (isset($_GET["ok"])): ?><div class="msg-ok">¡Permuta registrada!</div><?php endif; ?>
        <?php if ($error): ?><div class="msg-error"><?php echo h($error); ?></div><?php endif; ?>

        <?php if (!$logueado): ?>
            <div class="pagina-aviso">Para permutar tenés que <a href="IniciarSesion.php">iniciar sesión</a>.</div>
        <?php else: ?>
            <form method="POST" class="form-pagina">
                <label>Coche nuevo que querés</label>
                <select name="coche" required>
                    <?php foreach ($coches as $c): ?>
                        <option value="<?php echo $c["IDCoche"]; ?>"><?php echo h($c["Modelo"] . " - " . $c["Matricula"] . " - " . pesos($c["Precio"])); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Marca y modelo de tu usado</label>
                <select name="marca" required>
                    <?php foreach ($marcas as $m): ?>
                        <option value="<?php echo $m["IDMarca"]; ?>"><?php echo h($m["Marca"] . " " . $m["Modelo"]); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Matrícula de tu usado</label>
                <input type="text" name="matricula" maxlength="10" required>

                <label>Valor estimado de tu usado ($)</label>
                <input type="number" name="valor" min="1" step="1" required>

                <button type="submit" class="btn-comprar">Registrar permuta</button>
            </form>

            <h2 style="margin-top:30px">Mis permutas</h2>
            <?php if (!$permutas): ?>
                <p>Todavía no registraste permutas.</p>
            <?php else: ?>
                <div class="tabla-scroll">
                    <table class="tabla">
                        <thead><tr><th>Coche nuevo</th><th>Tu usado</th><th>Valor usado</th><th>Monto adicional</th></tr></thead>
                        <tbody>
                            <?php foreach ($permutas as $p): ?>
                                <tr>
                                    <td><?php echo h($p["Modelo"] . " (" . $p["MatNueva"] . ")"); ?></td>
                                    <td><?php echo h($p["MatUsada"]); ?></td>
                                    <td><?php echo pesos($p["ValorUsado"]); ?></td>
                                    <td><?php echo pesos($p["MontoAdicional"]); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <?php include 'PieDePagina.php'; ?>
</body>
</html>
