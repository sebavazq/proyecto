<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";
require_once "../modelos/Usuario.php";

$database = new Database();
$db = $database->getConnection();
$usuario = new Usuario($db);

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "POST") {
    $input = json_decode(file_get_contents("php://input"));

    if (isset($_GET["action"]) && $_GET["action"] === "login") {
        // LOGIN
        $usuario->usuario_login = $input->usuario_login;
        $password = $input->contrasena;

        $result = $usuario->getByLogin();
        if ($result && password_verify($password, $result["contrasena"])) {
            echo json_encode([
                "success" => true,
                "id_usuario" => $result["id_usuario"],
                "nombre" => $result["nombre"],
                "rol" => $result["rol"]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Credenciales inválidas"]);
        }
    } else {
        // REGISTRO
        $usuario->id_persona    = $input->id_persona;
        $usuario->nombre        = $input->nombre;
        $usuario->apellido      = $input->apellido;
        $usuario->email_cont    = $input->email_cont;
        $usuario->telefono_cont = $input->telefono_cont;
        $usuario->estado        = "solicitado"; // siempre comienza solicitado
        $usuario->usuario_login = $input->usuario_login;
        $usuario->rol           = "cooperativista";
        $usuario->contrasena    = $input->contrasena;

        echo json_encode(["success" => $usuario->create()]);
    }
}

