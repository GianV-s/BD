<?php
include 'config.php';
include 'funciones.php';

if (isset($_GET['tabla']) && isset($_GET['id']) && isset($_GET['clave_primaria'])) {
    $tabla = $_GET['tabla'];
    $id = $_GET['id'];
    $clave_primaria = $_GET['clave_primaria'];
    
    try {
        $sql = "DELETE FROM $tabla WHERE $clave_primaria = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("s", $id);
            
            if ($stmt->execute()) {
                header("Location: index.php?tabla=$tabla&mensaje=Registro eliminado exitosamente");
            } else {
                // Verificar si es error de foreign key
                if ($conn->errno == 1451) {
                    header("Location: index.php?tabla=$tabla&error=No se puede eliminar: Existen registros relacionados");
                } else {
                    header("Location: index.php?tabla=$tabla&error=Error al eliminar: " . $conn->error);
                }
            }
            
            $stmt->close();
        } else {
            header("Location: index.php?tabla=$tabla&error=Error en la consulta");
        }
    } catch (Exception $e) {
        header("Location: index.php?tabla=$tabla&error=Error: " . $e->getMessage());
    }
} else {
    header("Location: index.php?error=Parámetros incorrectos");
}

$conn->close();
?>