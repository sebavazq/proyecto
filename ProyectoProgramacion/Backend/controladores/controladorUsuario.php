<?php
require_once __DIR__ . '/../modelos/Usuario.php';

class UsuarioController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        $usuario = new Usuario($this->db);
        $result = $usuario->read();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode($data);
    }

    public function store($input) {
        $usuario = new Usuario($this->db);
        $usuario->id_persona    = $input->id_persona;
        $usuario->nombre        = $input->nombre;
        $usuario->apellido      = $input->apellido;
        $usuario->email_cont    = $input->email_cont;
        $usuario->telefono_cont = $input->telefono_cont;
        $usuario->estado        = $input->estado;
        $usuario->usuario_login = $input->usuario_login;
        $usuario->rol           = $input->rol;
        $usuario->contrasena    = $input->contrasena;

        echo json_encode(["success" => $usuario->create()]);
    }

    public function update($input) {
        $usuario = new Usuario($this->db);
        $usuario->id_usuario    = $input->id_usuario;
        $usuario->nombre        = $input->nombre;
        $usuario->apellido      = $input->apellido;
        $usuario->email_cont    = $input->email_cont;
        $usuario->telefono_cont = $input->telefono_cont;
        $usuario->estado        = $input->estado;
        $usuario->usuario_login = $input->usuario_login;
        $usuario->rol           = $input->rol;

        echo json_encode(["success" => $usuario->update()]);
    }

    public function delete($input) {
        $usuario = new Usuario($this->db);
        $usuario->id_usuario = $input->id_usuario;
        echo json_encode(["success" => $usuario->delete()]);
    }
}
