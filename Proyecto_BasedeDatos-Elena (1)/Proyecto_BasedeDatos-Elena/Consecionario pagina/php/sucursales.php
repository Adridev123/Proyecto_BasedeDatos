<?php
include_once __DIR__ . "/conexion.php";
include_once __DIR__ . "/funciones.php";

$sucursales = [];
$res = mysqli_query($conexion,
    "SELECT c.IDConsecionario, c.Nombre, c.Direccion, c.Horario,
            p.Nombre AS Provincia, t.Telefono, t.Gmail
     FROM Consecionarios c
     LEFT JOIN Provincias p ON p.IDProvincia = c.IDProvincia
     LEFT JOIN Contactos t  ON t.IDContacto = c.IDContacto
     ORDER BY c.Nombre");

while ($f = mysqli_fetch_assoc($res)) {
    $empleados = [];
    $r2 = mysqli_query($conexion, "SELECT Nombre, Apellido FROM Empleados WHERE IDConsecionario = " . (int)$f["IDConsecionario"]);
    while ($e = mysqli_fetch_assoc($r2)) {
        $empleados[] = $e["Nombre"] . " " . $e["Apellido"];
    }
    $sucursales[] = [
        "nombre"    => $f["Nombre"],
        "direccion" => $f["Direccion"],
        "provincia" => $f["Provincia"],
        "telefono"  => $f["Telefono"],
        "correo"    => $f["Gmail"],
        "horario"   => $f["Horario"],
        "empleados" => $empleados,
    ];
}
