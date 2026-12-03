<?php
// Funciones chiquitas que usan todas las páginas.

function h($t)      { return htmlspecialchars((string)$t); }
function pesos($n)  { return "$" . number_format((float)$n, 0, ",", "."); }

// Busca una fila de $lista cuyo $campo sea igual a $valor (o null si no existe)
function buscar($lista, $campo, $valor) {
    foreach ($lista as $fila) {
        if ($fila[$campo] == $valor) return $fila;
    }
    return null;
}

// Ejecuta cualquier consulta con parámetros y devuelve todas las filas (en INSERT devuelve [])
function consultar($conexion, $sql, $tipos = "", ...$params) {
    $stmt = mysqli_prepare($conexion, $sql);
    if ($tipos !== "") mysqli_stmt_bind_param($stmt, $tipos, ...$params);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
}

// Devuelve el IDCliente del usuario logueado (si todavía no es cliente, lo crea)
function idCliente($conexion) {
    $f = consultar($conexion, "SELECT IDCliente FROM Clientes WHERE IDUsuario = ?", "i", $_SESSION["usuario_id"]);
    if ($f) return $f[0]["IDCliente"];
    consultar($conexion, "INSERT INTO Clientes (Nombre, IDUsuario) VALUES (?, ?)", "si", $_SESSION["nombre"], $_SESSION["usuario_id"]);
    return mysqli_insert_id($conexion);
}

// Coches nuevos de los concesionarios. Si $sinVender es true, saca los ya comprados o permutados.
function cochesDisponibles($conexion, $sinVender = true) {
    $sql = "SELECT c.IDCoche, c.IDConsecionario, c.IDEmpleado, c.Matricula, c.Precio,
                   m.Nombre AS Marca, mo.Nombre AS Modelo, s.Nombre AS Sucursal
            FROM Coches c
            JOIN Marcas m          ON m.IDMarca = c.IDMarca
            JOIN Modelos mo        ON mo.IDModelo = m.IDModelo
            JOIN Consecionarios s  ON s.IDConsecionario = c.IDConsecionario";
    if ($sinVender) {
        $sql .= " WHERE NOT EXISTS (SELECT 1 FROM Compras x WHERE x.IDCoche = c.IDCoche)
                    AND NOT EXISTS (SELECT 1 FROM Permutaciones p WHERE p.IDCocheNuevo = c.IDCoche)";
    }
    return consultar($conexion, $sql . " ORDER BY mo.Nombre, c.Matricula");
}
