<?php
include 'config.php';
include 'funciones.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tabla = $_POST['tabla'];
    
    // Obtener columnas de la tabla
    $columnas = obtenerColumnas($conn, $tabla);
    
    // Construir consulta INSERT
    $campos = [];
    $valores = [];
    $tipos = "";
    $parametros = [];
    
    foreach($columnas as $columna) {
        $field = $columna['Field'];
        
        // Saltar campos auto-increment y campos no enviados
        if (stripos($columna['Extra'], 'auto_increment') !== false || !isset($_POST[$field])) {
            continue;
        }
        
        $campos[] = $field;
        $valores[] = "?";
        
        // Determinar tipo de parámetro
        if (stripos($columna['Type'], 'int') !== false || stripos($columna['Type'], 'decimal') !== false) {
            $tipos .= "d"; // número
        } else {
            $tipos .= "s"; // string
        }
        
        $parametros[] = $_POST[$field];
    }
    
    $sql = "INSERT INTO $tabla (" . implode(", ", $campos) . ") VALUES (" . implode(", ", $valores) . ")";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param($tipos, ...$parametros);
        
        if ($stmt->execute()) {
            header("Location: index.php?tabla=$tabla&mensaje=Registro creado exitosamente");
        } else {
            header("Location: index.php?tabla=$tabla&error=Error al crear registro: " . $conn->error);
        }
        
        $stmt->close();
    } else {
        header("Location: index.php?tabla=$tabla&error=Error en la consulta: " . $conn->error);
    }
}

$conn->close();
?>