<?php
include 'config.php';
include 'funciones.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tabla = $_POST['tabla'];
    $id = $_POST['id'];
    $clave_primaria = $_POST['clave_primaria'];
    
    // Obtener columnas de la tabla
    $columnas = obtenerColumnas($conn, $tabla);
    
    // Construir consulta UPDATE
    $updates = [];
    $tipos = "";
    $parametros = [];
    
    foreach($columnas as $columna) {
        $field = $columna['Field'];
        
        // Saltar campos auto-increment y campos no enviados
        if (stripos($columna['Extra'], 'auto_increment') !== false || !isset($_POST[$field])) {
            continue;
        }
        
        $updates[] = "$field = ?";
        
        // Determinar tipo de parámetro
        if (stripos($columna['Type'], 'int') !== false || stripos($columna['Type'], 'decimal') !== false) {
            $tipos .= "d"; // número
        } else {
            $tipos .= "s"; // string
        }
        
        $parametros[] = $_POST[$field];
    }
    
    // Agregar el ID al final
    $tipos .= "s";
    $parametros[] = $id;
    
    $sql = "UPDATE $tabla SET " . implode(", ", $updates) . " WHERE $clave_primaria = ?";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param($tipos, ...$parametros);
        
        if ($stmt->execute()) {
            header("Location: index.php?tabla=$tabla&mensaje=Registro actualizado exitosamente");
        } else {
            header("Location: index.php?tabla=$tabla&error=Error al actualizar: " . $conn->error);
        }
        
        $stmt->close();
    } else {
        header("Location: index.php?tabla=$tabla&error=Error en la consulta: " . $conn->error);
    }
} else {
    header("Location: index.php?error=Método no permitido");
}

$conn->close();
?>