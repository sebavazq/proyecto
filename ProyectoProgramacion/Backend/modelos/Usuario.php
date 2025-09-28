<?php

class Usuario {
    private $conn;
    private $table = "usuario";

    public $id_usuario;
    public $id_persona;
    public $nombre;
    public $apellido;
    public $email_cont;
    public $telefono_cont;
    public $estado;
    public $usuario_login;
    public $rol;
    public $contrasena;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table;
        return $this->conn->query($query);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  (id_persona, nombre, apellido, email_cont, telefono_cont, estado, usuario_login, rol, contrasena)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        if (!$stmt) return false;

        $hash = password_hash($this->contrasena, PASSWORD_BCRYPT);

        $stmt->bind_param(
            "issssssss",
            $this->id_persona,
            $this->nombre,
            $this->apellido,
            $this->email_cont,
            $this->telefono_cont,
            $this->estado,
            $this->usuario_login,
            $this->rol,
            $hash
        );

        return $stmt->execute();
    }

    public function getById($id) { 
        $sql = "SELECT * FROM $this->table WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($sql); 
        $stmt->bind_param("i", $id); 
        $stmt->execute(); 
        return $stmt->get_result()->fetch_assoc(); 
    }

    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET nombre=?, apellido=?, email_cont=?, telefono_cont=?, estado=?, usuario_login=?, rol=?
                  WHERE id_usuario=?";
        $stmt = $this->conn->prepare($query);

        if (!$stmt) return false;

        $stmt->bind_param(
            "sssssssi",
            $this->nombre,
            $this->apellido,
            $this->email_cont,
            $this->telefono_cont,
            $this->estado,
            $this->usuario_login,
            $this->rol,
            $this->id_usuario
        );

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id_usuario=?";
        $stmt = $this->conn->prepare($query);

        if (!$stmt) return false;

        $stmt->bind_param("i", $this->id_usuario);
        return $stmt->execute();
    }
}
