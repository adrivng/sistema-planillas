PHP
<?php
// public/empleados.php

require_once __DIR__ . '/../app/models/EmpleadoModel.php';

$model = new EmpleadoModel();

// Determinar la acción a realizar
$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

switch ($action) {
    case 'index':
        // Listar empleados
        $empleados = $model->obtenerTodos();
        include __DIR__ . '/../app/views/empleados/index.php';
        break;

    case 'nuevo':
        // Mostrar formulario de nuevo empleado
        include __DIR__ . '/../app/views/empleados/form.php';
        break;

    case 'editar':
        // Mostrar formulario de edición
        $empleado = $model->obtenerPorId($id);
        if (!$empleado) {
            die('Empleado no encontrado');
        }
        include __DIR__ . '/../app/views/empleados/form.php';
        break;

    case 'guardar':
        // Procesar el formulario (insertar o actualizar)
        if ($_POST) {
            $datos = [
                'nombre' => $_POST['nombre'],
                'apellido' => $_POST['apellido'],
                'cedula' => $_POST['cedula'],
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?: null,
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'direccion' => $_POST['direccion'],
                'cargo' => $_POST['cargo'],
                'salario_base' => $_POST['salario_base'] ?: 0,
                'fecha_ingreso' => $_POST['fecha_ingreso'] ?: null,
                'activo' => isset($_POST['activo']) ? 1 : 0
            ];

            if ($_POST['id']) {
                // Actualizar
                $model->actualizar($_POST['id'], $datos);
                $mensaje = "Empleado actualizado con éxito.";
            } else {
                // Insertar
                $model->insertar($datos);
                $mensaje = "Empleado creado con éxito.";
            }
            // Redirigir al listado con mensaje (usaremos sesión flash más adelante)
            header("Location: empleados.php?action=index&mensaje=" . urlencode($mensaje));
            exit;
        }
        break;

    case 'eliminar':
        if ($id) {
            $model->eliminar($id);
            header("Location: empleados.php?action=index&mensaje=Empleado eliminado");
            exit;
        }
        break;

    default:
        echo "Acción no válida";
        break;
}
?>