<?php
// Prevenir declaración múltiple
if (!function_exists('obtenerTablas')) {

function obtenerTablas($conn) {
    global $TABLAS_DISPONIBLES;
    return $TABLAS_DISPONIBLES;
}

function obtenerColumnas($conn, $tabla) {
    $columnas = array();
    $sql = "DESCRIBE $tabla";
    $result = $conn->query($sql);
    
    if ($result) {
        while($row = $result->fetch_assoc()) {
            $columnas[] = $row;
        }
    }
    return $columnas;
}

function obtenerDatosTabla($conn, $tabla) {
    $sql = "SELECT * FROM $tabla ORDER BY 1 DESC LIMIT 100";
    return $conn->query($sql);
}

function generarFormulario($columnas, $valores = array(), $tabla = '') {
    $html = '';
    foreach($columnas as $columna) {
        $field = $columna['Field'];
        $type = $columna['Type'];
        $required = ($columna['Null'] == 'NO') ? 'required' : '';
        
        // Saltar campos auto-increment
        if (stripos($columna['Extra'], 'auto_increment') !== false) {
            continue;
        }
        
        $value = isset($valores[$field]) ? htmlspecialchars($valores[$field]) : '';
        
        $html .= "<div class='form-group'>";
        $html .= "<label for='$field'>" . ucfirst(str_replace('_', ' ', $field)) . ":</label>";
        
        // Detectar tipo de campo
        if (stripos($field, 'fecha') !== false || stripos($field, 'date') !== false) {
            $html .= "<input type='date' id='$field' name='$field' value='$value' $required>";
        } elseif (stripos($type, 'varchar') !== false || stripos($type, 'text') !== false) {
            $html .= "<input type='text' id='$field' name='$field' value='$value' $required>";
        } elseif (stripos($type, 'int') !== false || stripos($type, 'decimal') !== false || stripos($type, 'number') !== false) {
            $html .= "<input type='number' id='$field' name='$field' value='$value' $required step='any'>";
        } else {
            $html .= "<input type='text' id='$field' name='$field' value='$value' $required>";
        }
        
        $html .= "</div>";
    }
    return $html;
}

function obtenerClavePrimaria($columnas) {
    foreach($columnas as $columna) {
        if ($columna['Key'] == 'PRI') {
            return $columna['Field'];
        }
    }
    return 'id';
}

} // Fin del if !function_exists
?>