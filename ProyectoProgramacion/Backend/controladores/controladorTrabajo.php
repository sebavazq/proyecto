<?php
require_once __DIR__ . '/../modelos/Trabajo.php';

class TrabajoController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        $trabajo = new Trabajo($this->db);
        $result = $trabajo->read();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
    }

    public function store($input) {
        $trabajo = new Trabajo($this->db);
        $trabajo->fch_registro    = $input->fch_registro;
        $trabajo->horas_cumplidas = $input->horas_cumplidas;
        $trabajo->id_registro     = $input->id_registro;
        $trabajo->id_usuario      = $input->id_usuario;
        $trabajo->motivo          = $input->motivo;
        $trabajo->semana          = $input->semana;

        echo json_encode(["success" => $trabajo->create()]);
    }

    public function update($input) {
        $trabajo = new Trabajo($this->db);
        $trabajo->id_registro     = $input->id_registro;
        $trabajo->fch_registro    = $input->fch_registro;
        $trabajo->horas_cumplidas = $input->horas_cumplidas;
        $trabajo->id_usuario      = $input->id_usuario;
        $trabajo->motivo          = $input->motivo;
        $trabajo->semana          = $input->semana;

        echo json_encode(["success" => $trabajo->update()]);
    }

    public function delete($input) {
        $trabajo = new Trabajo($this->db);
        $trabajo->id_registro = $input->id_registro;
        echo json_encode(["success" => $trabajo->delete()]);
    }
}
