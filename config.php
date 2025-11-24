<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "la_poderosisisma_base_de_datos"; // CAMBIA por el nombre real de tu BD

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$conn->set_charset("utf8");

// Definir tablas disponibles aquí para evitar múltiples inclusiones
$TABLAS_DISPONIBLES = [
    'PERSONA', 'EMPRESA', 'PRODUCTO', 'CATEGORIA', 'ALMACEN', 
    'STOCK', 'PROVEEDOR', 'ORDEN_COMPRA', 'DISTRIBUIDOR', 
    'REPARTIDOR', 'TRANSPORTE', 'ESTADO_ENVIO', 'DIRECCION', 
    'BOLETA', 'FACTURA', 'PEDIDO', 'DETALLE_PEDIDO'
];
?>