<?php

require __DIR__ . './db.php';


header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case "GET":
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $pdo->query("SELECT * FROM users WHERE id=$id");
            echo json_encode($result->fetch_assoc());
        } else {
            $result = $pdo->query("SELECT * FROM users");
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            echo json_encode($users);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        $name = $data['name'];
        $email = $data['email'];

        $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
        if ($pdo->query($sql)) {
            echo json_encode(["message" => "User created successfully"]);
        } else {
            echo json_encode(["error" => $pdo->error]);
        }
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $id = intval($data['id']);
        $name = $data['name'];
        $email = $data['email'];

        $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
        if ($pdo->query($sql)) {
            echo json_encode(["message" => "User updated"]);
        } else {
            echo json_encode(["error" => $pdo->error]);
        }
        break;

    case "DELETE":
        $data = json_decode(file_get_contents("php://input"), true);
        $id = intval($data['id']);

        $sql = "DELETE FROM users WHERE id=$id";
        if ($pdo->query($sql)) {
            echo json_encode(["message" => "User deleted"]);
        } else {
            echo json_encode(["error" => $pdo->error]);
        }
        break;

    default:
        echo json_encode(["error" => "Invalid Request"]);
        break;
}
?>
