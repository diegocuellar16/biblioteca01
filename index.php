<?php
// Asegúrate de que las rutas a los archivos sean correctas según la estructura de tu proyecto.
require_once 'classes/Biblioteca.php';
require_once 'classes/Libro.php';
require_once 'classes/Usuario.php';
// Instanciar la clase Biblioteca
$biblioteca = new Biblioteca();

// Manejar lógica de enrutamiento (GET)
$action = $_GET['action'] ?? 'libros'; // 'libros' será la vista por defecto

// Manejar acciones de los formularios (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['agregar_libro'])) {
        $libro = new Libro($_POST['titulo'], $_POST['autor'], $_POST['isbn'], $_POST['cantidad']);
        $biblioteca->agregarLibro($libro);
    } elseif (isset($_POST['eliminar_libro'])) {
        $biblioteca->eliminarLibro($_POST['id']);
    } elseif (isset($_POST['agregar_usuario'])) {
        $usuario = new Usuario($_POST['nombre'], $_POST['email'], $_POST['telefono']);
        $biblioteca->agregarUsuario($usuario);
    } elseif (isset($_POST['eliminar_usuario'])) {
        $biblioteca->eliminarUsuario($_POST['id']);
    } elseif (isset($_POST['prestar_libro'])) {
        $biblioteca->prestarLibro($_POST['libro_id'], $_POST['usuario_id']);
    } elseif (isset($_POST['devolver_libro'])) {
        $biblioteca->devolverLibro($_POST['prestamo_id']);
    }
    
    // Redirigir para evitar que el formulario se reenvíe al recargar la página (Patrón PRG)
    header("Location: index.php?action=$action");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Biblioteca</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f7f6; color: #333; }
        .container { max-width: 900px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #2c3e50; }
        
        /* Navegación */
        nav { display: flex; justify-content: center; gap: 15px; margin-bottom: 30px; background: #34495e; padding: 15px; border-radius: 5px; }
        nav a { text-decoration: none; color: white; font-weight: bold; padding: 8px 16px; border-radius: 4px; transition: background 0.3s; }
        nav a:hover, nav a.active { background: #1abc9c; }

        /* Formularios */
        .form-container { background: #ecf0f1; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .form-container form { display: flex; flex-wrap: wrap; gap: 10px; }
        .form-container input, .form-container select { flex: 1; min-width: 150px; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; border: none; background: #3498db; color: white; font-weight: bold; border-radius: 4px; cursor: pointer; }
        button:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; padding: 5px 10px; font-size: 0.9em; }
        .btn-danger:hover { background: #c0392b; }

        /* Tablas */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; color: #333; }
        tr:hover { background-color: #f9f9f9; }
        .form-inline { margin: 0; padding: 0; background: none; display: inline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Biblioteca Mini-App</h1>
        
        <nav>
            <a href="index.php?action=libros" <?= $action == 'libros' ? 'class="active"' : '' ?>>Inicio / Libros</a>
            <a href="index.php?action=usuarios" <?= $action == 'usuarios' ? 'class="active"' : '' ?>>Usuarios</a>
            <a href="index.php?action=prestamos" <?= $action == 'prestamos' ? 'class="active"' : '' ?>>Préstamos</a>
        </nav>

        <div id="content">
            
            <?php if ($action === 'libros'): ?>
                <h2>Gestión de Libros</h2>
                
                <div class="form-container">
                    <form method="POST">
                        <input type="text" name="titulo" placeholder="Título del libro" required>
                        <input type="text" name="autor" placeholder="Autor" required>
                        <input type="text" name="isbn" placeholder="ISBN" required>
                        <input type="number" name="cantidad" placeholder="Cantidad" min="1" required>
                        <button type="submit" name="agregar_libro">Agregar Libro</button>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>ISBN</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($biblioteca->obtenerLibros() as $libro): ?>
                        <tr>
                            <td><?= htmlspecialchars($libro['id']) ?></td>
                            <td><?= htmlspecialchars($libro['titulo']) ?></td>
                            <td><?= htmlspecialchars($libro['autor']) ?></td>
                            <td><?= htmlspecialchars($libro['isbn']) ?></td>
                            <td><?= htmlspecialchars($libro['cantidad']) ?></td>
                            <td>
                                <form method="POST" class="form-inline">
                                    <input type="hidden" name="id" value="<?= $libro['id'] ?>">
                                    <button type="submit" name="eliminar_libro" class="btn-danger" onclick="return confirm('¿Eliminar este libro?');">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            
            <?php elseif ($action === 'usuarios'): ?>
                <h2>Gestión de Usuarios</h2>
                
                <div class="form-container">
                    <form method="POST">
                        <input type="text" name="nombre" placeholder="Nombre completo" required>
                        <input type="email" name="email" placeholder="Correo electrónico" required>
                        <input type="text" name="telefono" placeholder="Teléfono" required>
                        <button type="submit" name="agregar_usuario">Agregar Usuario</button>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($biblioteca->obtenerUsuarios() as $usuario): ?>
                        <tr>
                            <td><?= htmlspecialchars($usuario['id']) ?></td>
                            <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                            <td><?= htmlspecialchars($usuario['email']) ?></td>
                            <td><?= htmlspecialchars($usuario['telefono']) ?></td>
                            <td>
                                <form method="POST" class="form-inline">
                                    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                                    <button type="submit" name="eliminar_usuario" class="btn-danger" onclick="return confirm('¿Eliminar este usuario?');">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php elseif ($action === 'prestamos'): ?>
                <h2>Gestión de Préstamos</h2>
                
                <?php 
                    // Obtener los datos necesarios para los selects (desplegables)
                    $librosDisponibles = array_filter($biblioteca->obtenerLibros(), function($l) { return $l['cantidad'] > 0; });
                    $usuarios = $biblioteca->obtenerUsuarios();
                ?>

                <div class="form-container">
                    <form method="POST">
                        <select name="libro_id" required>
                            <option value="">-- Seleccionar Libro --</option>
                            <?php foreach($librosDisponibles as $libro): ?>
                                <option value="<?= $libro['id'] ?>"><?= htmlspecialchars($libro['titulo']) ?> (Stock: <?= $libro['cantidad'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        
                        <select name="usuario_id" required>
                            <option value="">-- Seleccionar Usuario --</option>
                            <?php foreach($usuarios as $usuario): ?>
                                <option value="<?= $usuario['id'] ?>"><?= htmlspecialchars($usuario['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" name="prestar_libro">Registrar Préstamo</button>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Libro</th>
                            <th>Usuario</th>
                            <th>Fecha Préstamo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($biblioteca->obtenerPrestamosActivos() as $prestamo): ?>
                        <tr>
                            <td><?= htmlspecialchars($prestamo['id']) ?></td>
                            <td><?= htmlspecialchars($prestamo['libro']) ?></td>
                            <td><?= htmlspecialchars($prestamo['usuario']) ?></td>
                            <td><?= htmlspecialchars($prestamo['fecha_prestamo']) ?></td>
                            <td><strong><?= htmlspecialchars($prestamo['estado']) ?></strong></td>
                            <td>
                                <form method="POST" class="form-inline">
                                    <input type="hidden" name="prestamo_id" value="<?= $prestamo['id'] ?>">
                                    <button type="submit" name="devolver_libro" style="background:#27ae60;">Devolver</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>