<?php
require_once __DIR__ . '/../modelos/Pago.php';

class PagoController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        $pago = new Pago($this->db);
        $result = $pago->read();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
    }

    public function store($input) {
        $pago = new Pago($this->db);
        $pago->tipo_pago  = $input->tipo_pago;
        $pago->monto      = $input->monto;
        $pago->fecha      = $input->fecha;
        $pago->id_usuario = $input->id_usuario;
        $pago->estado     = $input->estado;

        echo json_encode(["success" => $pago->create()]);
    }

    public function update($input) {
        $pago = new Pago($this->db);
        $pago->id_pago    = $input->id_pago;
        $pago->tipo_pago  = $input->tipo_pago;
        $pago->monto      = $input->monto;
        $pago->fecha      = $input->fecha;
        $pago->id_usuario = $input->id_usuario;
        $pago->estado     = $input->estado;

        echo json_encode(["success" => $pago->update()]);
    }

    public function delete($input) {
        $pago = new Pago($this->db);
        $pago->id_pago = $input->id_pago;
        echo json_encode(["success" => $pago->delete()]);
    }
}
