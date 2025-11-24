<?php
include 'config.php';
include 'funciones.php';

$tabla_actual = isset($_GET['tabla']) ? $_GET['tabla'] : 'PERSONA';
$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : '';
$columna_filtro = isset($_GET['columna_filtro']) ? $_GET['columna_filtro'] : '';

// Construir consulta con filtros
$sql = "SELECT * FROM $tabla_actual";
$where_conditions = [];

if ($filtro && $columna_filtro) {
    $where_conditions[] = "$columna_filtro LIKE '%$filtro%'";
}

if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(" AND ", $where_conditions);
}

$sql .= " ORDER BY 1 DESC";

$result = $conn->query($sql);
$columnas = obtenerColumnas($conn, $tabla_actual);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROYECTOBDDEMO - Reportes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        .layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px; }
        .sidebar-header { margin-bottom: 20px; }
        .sidebar-header h2 { color: white; }
        .nav-item { display: block; padding: 10px; color: white; text-decoration: none; margin-bottom: 5px; }
        .nav-item:hover { background: #34495e; }
        .nav-item.active { background: #3498db; }
        .main-content { flex: 1; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { margin-bottom: 20px; }
        
        .filtros-container { background: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .form-filtros { display: grid; grid-template-columns: 1fr 1fr auto auto; gap: 15px; align-items: end; }
        .filtro-group { display: flex; flex-direction: column; }
        .filtro-group label { margin-bottom: 5px; font-weight: bold; }
        .filtro-group select, .filtro-group input { padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        
        .export-actions { background: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .export-buttons { display: flex; gap: 15px; margin-top: 15px; }
        
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-success { background: #27ae60; color: white; }
        .btn-info { background: #3498db; color: white; }
        .btn-primary { background: #2c3e50; color: white; }
        .btn-secondary { background: #95a5a6; color: white; }
        
        .table-container { background: white; padding: 20px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #34495e; color: white; }
        .resumen { margin-top: 15px; padding: 15px; background: #f8f9fa; border-radius: 5px; text-align: center; }
        
        @media (max-width: 768px) {
            .form-filtros { grid-template-columns: 1fr; }
            .export-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>📊 PROYECTOBDDEMO</h2>
                <p>Módulo de Reportes</p>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item">← Volver al CRUD</a>
                <?php foreach($TABLAS_DISPONIBLES as $tabla): ?>
                    <a href="reportes.php?tabla=<?php echo $tabla; ?>" 
                       class="nav-item <?php echo $tabla_actual == $tabla ? 'active' : ''; ?>">
                        📈 <?php echo $tabla; ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="container">
                <div class="header">
                    <h1>📊 Reporte: <?php echo $tabla_actual; ?></h1>
                    <p>Total de registros: <strong><?php echo $result->num_rows; ?></strong></p>
                </div>

                <!-- Filtros -->
                <div class="filtros-container">
                    <h3>🔍 Filtros de Búsqueda</h3>
                    <form method="GET" class="form-filtros">
                        <input type="hidden" name="tabla" value="<?php echo $tabla_actual; ?>">
                        
                        <div class="filtro-group">
                            <label>Columna a filtrar:</label>
                            <select name="columna_filtro">
                                <option value="">-- Seleccionar columna --</option>
                                <?php foreach($columnas as $columna): ?>
                                    <option value="<?php echo $columna['Field']; ?>" 
                                        <?php echo $columna_filtro == $columna['Field'] ? 'selected' : ''; ?>>
                                        <?php echo $columna['Field']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="filtro-group">
                            <label>Texto a buscar:</label>
                            <input type="text" name="filtro" value="<?php echo htmlspecialchars($filtro); ?>" 
                                   placeholder="Ingrese texto para filtrar...">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Aplicar Filtros</button>
                        <a href="reportes.php?tabla=<?php echo $tabla_actual; ?>" class="btn btn-secondary">Limpiar</a>
                    </form>
                </div>

                <!-- Acciones de Exportación -->
                <div class="export-actions">
                    <h3>📤 Exportar Reporte</h3>
                    <div class="export-buttons">
                        <a href="exportar_excel.php?tabla=<?php echo $tabla_actual; ?>&filtro=<?php echo urlencode($filtro); ?>&columna_filtro=<?php echo urlencode($columna_filtro); ?>" 
                           class="btn btn-success">
                            📄 Exportar a Excel
                        </a>
                        <button onclick="window.print()" class="btn btn-info">🖨️ Imprimir Reporte</button>
                    </div>
                </div>

                <!-- Tabla de Reporte -->
                <div class="table-container">
                    <h3>📋 Datos del Reporte</h3>
                    
                    <?php if($result->num_rows > 0): ?>
                        <div class="table-wrapper">
                            <table class="reporte-table">
                                <thead>
                                    <tr>
                                        <?php foreach($columnas as $columna): ?>
                                            <th><?php echo $columna['Field']; ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <?php foreach($columnas as $columna): ?>
                                                <td><?php echo htmlspecialchars($row[$columna['Field']] ?? ''); ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="resumen">
                            <p><strong>Resumen:</strong> Se muestran <?php echo $result->num_rows; ?> registros de <?php echo $tabla_actual; ?></p>
                            <?php if($filtro): ?>
                                <p><strong>Filtro aplicado:</strong> <?php echo $columna_filtro; ?> contiene "<?php echo $filtro; ?>"</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-data">
                            <p>No se encontraron registros con los filtros aplicados</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>