<?php
include 'config.php';
include 'funciones.php';

if (isset($_GET['tabla'])) {
    $tabla = $_GET['tabla'];
    $filtro = $_GET['filtro'] ?? '';
    $columna_filtro = $_GET['columna_filtro'] ?? '';
    
    // Construir consulta
    $sql = "SELECT * FROM $tabla";
    if ($filtro && $columna_filtro) {
        $sql .= " WHERE $columna_filtro LIKE '%$filtro%'";
    }
    $sql .= " ORDER BY 1 DESC";
    
    $result = $conn->query($sql);
    $columnas = obtenerColumnas($conn, $tabla);
    
    // Configurar headers para Excel
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="reporte_' . $tabla . '_' . date('Y-m-d') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Generar contenido HTML que Excel entenderá
    echo "<html>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<style>";
    echo "table { border-collapse: collapse; width: 100%; }";
    echo "th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }";
    echo "th { background-color: #4CAF50; color: white; font-weight: bold; }";
    echo "tr:nth-child(even) { background-color: #f2f2f2; }";
    echo "</style>";
    echo "</head>";
    echo "<body>";
    
    // Título del reporte
    echo "<h2>Reporte: " . $tabla . "</h2>";
    echo "<p>Fecha de exportación: " . date('d/m/Y H:i:s') . "</p>";
    echo "<p>Total de registros: " . $result->num_rows . "</p>";
    
    if ($filtro) {
        echo "<p>Filtro aplicado: " . $columna_filtro . " contiene \"" . $filtro . "\"</p>";
    }
    
    echo "<table border='1'>";
    
    // Encabezados de la tabla
    echo "<tr>";
    foreach($columnas as $columna) {
        echo "<th>" . $columna['Field'] . "</th>";
    }
    echo "</tr>";
    
    // Datos de la tabla
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach($columnas as $columna) {
            echo "<td>" . ($row[$columna['Field']] ?? '') . "</td>";
        }
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Pie de página
    echo "<br><p><em>Exportado desde PROYECTOBDDEMO</em></p>";
    
    echo "</body>";
    echo "</html>";
    exit;
    
} else {
    header("Location: reportes.php?error=No se especificó tabla para exportar");
}

$conn->close();
?>