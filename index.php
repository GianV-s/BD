<?php 
include 'config.php';
include 'funciones.php';

// Tabla por defecto
$tabla_actual = isset($_GET['tabla']) ? $_GET['tabla'] : 'PERSONA';

// Verificar si la tabla existe
if (!in_array($tabla_actual, $TABLAS_DISPONIBLES)) {
    $tabla_actual = 'PERSONA';
}

$columnas = obtenerColumnas($conn, $tabla_actual);
$clave_primaria = obtenerClavePrimaria($columnas);
$datos = obtenerDatosTabla($conn, $tabla_actual);

// Obtener registro para editar si existe
$registro_editar = array();
if (isset($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    $sql_editar = "SELECT * FROM $tabla_actual WHERE $clave_primaria = ?";
    $stmt = $conn->prepare($sql_editar);
    if ($stmt) {
        $stmt->bind_param("s", $id_editar);
        $stmt->execute();
        $result_editar = $stmt->get_result();
        if ($result_editar->num_rows > 0) {
            $registro_editar = $result_editar->fetch_assoc();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROYECTOBDDEMO - <?php echo $tabla_actual; ?></title>
    <style>
        /* ESTILOS BÁSICOS INLINE para asegurar funcionamiento */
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
        .form-container { background: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin-right: 10px; }
        .btn-primary { background: #3498db; color: white; }
        .btn-secondary { background: #95a5a6; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .table-container { background: white; padding: 20px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #34495e; color: white; }
        .mensaje { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .exito { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>🏢 PROYECTOBDDEMO</h2>
                <p>Sistema de Gestión</p>
            </div>
            <nav class="sidebar-nav">
                <?php foreach($TABLAS_DISPONIBLES as $tabla): ?>
                    <a href="index.php?tabla=<?php echo $tabla; ?>" 
                       class="nav-item <?php echo $tabla_actual == $tabla ? 'active' : ''; ?>">
                        <?php echo $tabla; ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="container">
                <div class="header">
                    <h1>📊 <?php echo $tabla_actual; ?></h1>
                    <p>Gestión de registros - <?php echo $datos->num_rows; ?> registros encontrados</p>
                <div class="header-actions">
                <a href="reportes.php?tabla=<?php echo $tabla_actual; ?>" class="btn btn-info">
                📈 Ver Reportes
            </a>
        </div>
                </div>

                <!-- Mensajes -->
                <?php if(isset($_GET['mensaje'])): ?>
                    <div class="mensaje exito">✅ <?php echo $_GET['mensaje']; ?></div>
                <?php endif; ?>
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="mensaje error">❌ <?php echo $_GET['error']; ?></div>
                <?php endif; ?>

                <!-- Formulario para agregar/editar -->
                <div class="form-container">
                    <h2><?php echo isset($_GET['editar']) ? '✏️ Editar Registro' : '➕ Agregar Nuevo Registro'; ?></h2>
                    <form action="<?php echo isset($_GET['editar']) ? 'editar.php' : 'crear.php'; ?>" method="POST">
                        <input type="hidden" name="tabla" value="<?php echo $tabla_actual; ?>">
                        
                        <?php if(isset($_GET['editar'])): ?>
                            <input type="hidden" name="id" value="<?php echo $_GET['editar']; ?>">
                            <input type="hidden" name="clave_primaria" value="<?php echo $clave_primaria; ?>">
                        <?php endif; ?>
                        
                        <?php echo generarFormulario($columnas, $registro_editar, $tabla_actual); ?>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <?php echo isset($_GET['editar']) ? 'Actualizar' : 'Guardar'; ?>
                            </button>
                            
                            <?php if(isset($_GET['editar'])): ?>
                                <a href="index.php?tabla=<?php echo $tabla_actual; ?>" class="btn btn-secondary">Cancelar</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Lista de registros -->
                <div class="table-container">
                    <h2>📋 Lista de Registros</h2>
                    
                    <?php if($datos->num_rows > 0): ?>
                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <?php foreach($columnas as $columna): ?>
                                            <th><?php echo $columna['Field']; ?></th>
                                        <?php endforeach; ?>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $datos->fetch_assoc()): ?>
                                        <tr>
                                            <?php foreach($columnas as $columna): ?>
                                                <td><?php echo htmlspecialchars($row[$columna['Field']] ?? ''); ?></td>
                                            <?php endforeach; ?>
                                            <td>
                                                <a href="index.php?tabla=<?php echo $tabla_actual; ?>&editar=<?php echo $row[$clave_primaria]; ?>" 
                                                   class="btn btn-warning">Editar</a>
                                                <a href="eliminar.php?tabla=<?php echo $tabla_actual; ?>&id=<?php echo $row[$clave_primaria]; ?>&clave_primaria=<?php echo $clave_primaria; ?>" 
                                                   class="btn btn-danger" 
                                                   onclick="return confirm('¿Estás seguro de eliminar?')">Eliminar</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="no-data">
                            <p>No hay registros en esta tabla</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>