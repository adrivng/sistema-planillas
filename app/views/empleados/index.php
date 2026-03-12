<?php
// app/views/empleados/index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Empleados</title>
    <link rel="stylesheet" href="/proy_planillas/public/css/estilos.css">
</head>
<body>
    <h1>Listado de Empleados</h1>
    <p><a href="?action=nuevo">➕ Nuevo Empleado</a></p>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="mensaje"><?= htmlspecialchars($_GET['mensaje']) ?></div>
    <?php endif; ?>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Cédula</th>
            <th>Cargo</th>
            <th>Salario Base</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($empleados as $emp): ?>
        <tr>
            <td><?= $emp['id'] ?></td>
            <td><?= htmlspecialchars($emp['nombre']) ?></td>
            <td><?= htmlspecialchars($emp['apellido']) ?></td>
            <td><?= htmlspecialchars($emp['cedula']) ?></td>
            <td><?= htmlspecialchars($emp['cargo']) ?></td>
            <td><?= number_format($emp['salario_base'], 2) ?></td>
            <td><?= $emp['activo'] ? 'Sí' : 'No' ?></td>
            <td>
                <a href="?action=editar&id=<?= $emp['id'] ?>">Editar</a> |
                <a href="?action=eliminar&id=<?= $emp['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>