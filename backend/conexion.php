<?php

class Conexion {
    private $servidor = "localhost";
    private $usuario = "admin";
    private $password = "admin";
    private $baseDatos = "aguilerabank";
    private $puerto = "5432";

    public function conectar() {
        try {
            $conexion = new PDO(
                "pgsql:host={$this->servidor};port={$this->puerto};dbname={$this->baseDatos}",
                $this->usuario,
                $this->password
            );

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexion;

        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}