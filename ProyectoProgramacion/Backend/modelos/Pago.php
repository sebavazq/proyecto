<?php

class Pago {
    private $conn;
    private $table_name = "pago";

    public $id_pago;
    public $tipo_pago;
    public $monto;
    public $fecha;
    public $id_usuario;
    public $estado;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name;
        return $this->conn->query($query);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (tipo_pago, monto, fecha, id_usuario, estado) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if (!$stmt) return false;

        $stmt->bind_param(
            "sdsis",
            $this->tipo_pago,
            $this->monto,
            $this->fecha,
            $this->id_usuario,
            $this->estado
        );
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET tipo_pago=?, monto=?, fecha=?, id_usuario=?, estado=? 
                  WHERE id_pago=?";
        $stmt = $this->conn->prepare($query);
        if (!$stmt) return false;

        $stmt->bind_param(
            "sdsisi",
            $this->tipo_pago,
            $this->monto,
            $this->fecha,
            $this->id_usuario,
            $this->estado,
            $this->id_pago
        );
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_pago=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id_pago);
        return $stmt->execute();
    }
}
