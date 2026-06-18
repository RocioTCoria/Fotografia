<?php

$conexion = new mysqli(
    "localhost",
    "root",
    "",
    "sesiondefotos"
);

if ($conexion->connect_error) {
    die("Error de conexión");
}