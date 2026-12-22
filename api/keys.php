
<?php
// Keep this file free from whitespace or BOM before the PHP opening tag.

ini_set("display_errors", "0");
ini_set("log_errors", "1");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=UTF-8");

function sendJsonResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}

try {

    require_once __DIR__ . "/../config/database.php";
    require_once __DIR__ . "/../models/ApiKey.php";

    if (!isset($_SESSION["user_id"])) {
        sendJsonResponse(
            ["message" => "Please login first"],
            401
        );
    }

    $database = new Database();
    $db = $database->connect();

    $apiKeyModel = new ApiKey($db);
    $userId = $_SESSION["user_id"];

    $method = $_SERVER["REQUEST_METHOD"];

    if ($method === "GET") {

        $keys = $apiKeyModel->getAll($userId);

        sendJsonResponse($keys);

    } elseif ($method === "POST") {

        $data = json_decode(file_get_contents("php://input"), true);

        if (!is_array($data)) {
            sendJsonResponse(
                ["message" => "Invalid JSON input"],
                400
            );
        }

        $apiName = trim($data["api_name"] ?? "");

        if ($apiName === "") {
            sendJsonResponse(
                ["message" => "API name is required"],
                400
            );
        }

        $apiKey = $apiKeyModel->create($userId, $apiName);

        if (!$apiKey) {
            sendJsonResponse(
                ["message" => "API key generation failed"],
                500
            );
        }

        sendJsonResponse([
            "message" => "API key created successfully",
            "api_key" => $apiKey
        ], 201);

    } elseif ($method === "DELETE") {

        $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

        if (!$id) {
            sendJsonResponse(
                ["message" => "Valid API key ID is required"],
                400
            );
        }

        if ($apiKeyModel->revoke($id, $userId)) {

            sendJsonResponse([
                "message" => "API key revoked successfully"
            ]);

        } else {

            sendJsonResponse(
                ["message" => "API key not found"],
                404
            );
        }

    } else {

        sendJsonResponse(
            ["message" => "Method not allowed"],
            405
        );
    }

} catch (Throwable $e) {

    error_log("API Keys Error: " . $e->getMessage());

    sendJsonResponse([
        "message" => "Server error. Please try again."
    ], 500);
}
