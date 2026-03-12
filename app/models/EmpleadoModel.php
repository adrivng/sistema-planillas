<?php
// app/models/EmpleadoModel.php

require_once __DIR__ . '/../../config/database.php';

class EmpleadoModel {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Obtener todos los empleados activos (o todos si se desea)
     */
    public function obtenerTodos() {
        $stmt = $this->pdo->query("SELECT * FROM empleados ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener un empleado por su ID
     */
    public function obtenerPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM empleados WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Insertar un nuevo empleado
     */
    public function insertar($datos) {
        $sql = "INSERT INTO empleados (nombre, apellido, cedula, fecha_nacimiento, telefono, email, direccion, cargo, salario_base, fecha_ingreso, activo) 
                VALUES (:nombre, :apellido, :cedula, :fecha_nacimiento, :telefono, :email, :direccion, :cargo, :salario_base, :fecha_ingreso, :activo)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datos);
    }

    /**
     * Actualizar un empleado existente
     */
    public function actualizar($id, $datos) {
        $sql = "UPDATE empleados SET 
                    nombre = :nombre,
                    apellido = :apellido,
                    cedula = :cedula,
                    fecha_nacimiento = :fecha_nacimiento,
                    telefono = :telefono,
                    email = :email,
                    direccion = :direccion,
                    cargo = :cargo,
                    salario_base = :salario_base,
                    fecha_ingreso = :fecha_ingreso,
                    activo = :activo
                WHERE id = :id";
        $datos['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datos);
    }

    /**
     * Eliminar un empleado (borrado físico, aunque podrías implementar borrado lógico)
     */
    public function eliminar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM empleados WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Buscar empleados por criterio (ejemplo: nombre o cédula)
     */
    public function buscar($termino) {
        $sql = "SELECT * FROM empleados WHERE nombre LIKE :termino OR apellido LIKE :termino OR cedula LIKE :termino";
        $stmt = $this->pdo->prepare($sql);
        $termino = "%$termino%";
        $stmt->bindParam(':termino', $termino);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>