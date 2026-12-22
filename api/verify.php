
<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/ApiKey.php";

// Allow only GET requests
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    exit;
}

// Get API key from Authorization header
$headers = getallheaders();
$authHeader = $headers["Authorization"] ?? "";

if (!preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "API key is missing"
    ]);
    exit;
}

$apiKey = $matches[1];

// Database connection
$database = new Database();
$db = $database->connect();

$apiKeyModel = new ApiKey($db);

// Validate API key
$result = $apiKeyModel->validateKey($apiKey);

if ($result) {
    http_response_code(200);

    echo json_encode([
        "success" => true,
        "message" => "Valid API Key",
        "api_name" => $result["api_name"]
    ]);
} else {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Invalid or revoked API Key"
    ]);
}
