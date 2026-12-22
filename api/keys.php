
<?php

session_start();
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/ApiKey.php";

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["message" => "Please login first"]);
    exit;
}

$database = new Database();
$db = $database->connect();

$apiKeyModel = new ApiKey($db);
$userId = $_SESSION["user_id"];

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {

    echo json_encode($apiKeyModel->getAll($userId));

} elseif ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);
    $apiName = trim($data["api_name"] ?? "");

    if ($apiName === "") {
        http_response_code(400);
        echo json_encode(["message" => "API name is required"]);
        exit;
    }

    $apiKey = $apiKeyModel->create($userId, $apiName);

    if ($apiKey) {
        http_response_code(201);
        echo json_encode([
            "message" => "API key created successfully",
            "api_key" => $apiKey
        ]);
    }

} elseif ($method === "DELETE") {

    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        http_response_code(400);
        echo json_encode(["message" => "Valid API key ID is required"]);
        exit;
    }

    if ($apiKeyModel->revoke($id, $userId)) {
        echo json_encode(["message" => "API key revoked successfully"]);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "API key not found"]);
    }

} else {

    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
}
