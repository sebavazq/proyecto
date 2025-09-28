<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, PUT");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";
require_once "../modelos/Usuario.php";

$database = new Database();
$db = $database->getConnection();
$usuario = new Usuario($db);

$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {
    case "GET":
        if (isset($_GET["id_usuario"])) {
            $data = $usuario->getById($_GET["id_usuario"]);
            echo json_encode($data);
        } else {
            echo json_encode(["error" => "Falta id_usuario"]);
        }
        break;

    case "PUT":
        $input = json_decode(file_get_contents("php://input"));

        $usuario->id_usuario    = $input->id_usuario;
        $usuario->nombre        = $input->nombre;
        $usuario->apellido      = $input->apellido;
        $usuario->email_cont    = $input->email_cont;
        $usuario->telefono_cont = $input->telefono_cont;
        $usuario->estado        = $input->estado; // normalmente "registrado"
        $usuario->usuario_login = $input->usuario_login;
        $usuario->rol           = $input->rol;

        echo json_encode(["success" => $usuario->update()]);
        break;
}
