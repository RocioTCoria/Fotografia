<?php

require "conexion.php";

$nombre = $_POST["nombre"];
$email = $_POST["email"];
$fecha = $_POST["fecha"];
$hora = $_POST["hora"];
$tipo = $_POST["tipo_sesion"];

$sql = "INSERT INTO citas
(nombre, email, fecha, hora, tipo_sesion)
VALUES
('$nombre', '$email', '$fecha', '$hora', '$tipo')";

if ($conexion->query($sql)) {
    echo "Cita guardada correctamente";
} else {
    echo "Error al guardar";
}