<?php
// app/views/empleados/form.php
// $empleado está definido si es edición, sino es null
$emp = $empleado ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $emp ? 'Editar' : 'Nuevo' ?> Empleado</title>
    <link rel="stylesheet" href="/proy_planillas/public/css/estilos.css">
</head>
<body>
    <h1><?= $emp ? 'Editar Empleado' : 'Nuevo Empleado' ?></h1>
    <form action="?action=guardar" method="post">
        <input type="hidden" name="id" value="<?= $emp['id'] ?? '' ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($emp['nombre'] ?? '') ?>" required><br>

        <label>Apellido:</label>
        <input type="text" name="apellido" value="<?= htmlspecialchars($emp['apellido'] ?? '') ?>" required><br>

        <label>Cédula:</label>
        <input type="text" name="cedula" value="<?= htmlspecialchars($emp['cedula'] ?? '') ?>" required><br>

        <label>Fecha Nacimiento:</label>
        <input type="date" name="fecha_nacimiento" value="<?= $emp['fecha_nacimiento'] ?? '' ?>"><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?= htmlspecialchars($emp['telefono'] ?? '') ?>"><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($emp['email'] ?? '') ?>"><br>

        <label>Dirección:</label>
        <textarea name="direccion"><?= htmlspecialchars($emp['direccion'] ?? '') ?></textarea><br>

        <label>Cargo:</label>
        <input type="text" name="cargo" value="<?= htmlspecialchars($emp['cargo'] ?? '') ?>"><br>

        <label>Salario Base:</label>
        <input type="number" step="0.01" name="salario_base" value="<?= $emp['salario_base'] ?? '' ?>"><br>

        <label>Fecha Ingreso:</label>
        <input type="date" name="fecha_ingreso" value="<?= $emp['fecha_ingreso'] ?? '' ?>"><br>

        <label>
            <input type="checkbox" name="activo" value="1" <?= isset($emp['activo']) && $emp['activo'] ? 'checked' : '' ?>> Activo
        </label><br>

        <input type="submit" value="Guardar">
        <a href="?action=index">Cancelar</a>
    </form>
</body>
</html>
