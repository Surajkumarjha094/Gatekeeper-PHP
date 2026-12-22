
<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/user.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Only POST method allowed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid JSON input"]);
    exit;
}

$name = trim($data["name"] ?? "");
$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

if (empty($name) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(["message" => "All fields are required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid email address"]);
    exit;
}

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(["message" => "Password must be at least 6 characters"]);
    exit;
}

try {
    $database = new Database();
    $db = $database->connect();

    $user = new User($db);

    if ($user->register($name, $email, $password)) {
        http_response_code(201);
        echo json_encode(["message" => "User registered successfully"]);
        exit;
    }

    http_response_code(500);
    echo json_encode(["message" => "Registration failed"]);

} catch (PDOException $e) {
    error_log("Registration database error: " . $e->getMessage());

    if ($e->getCode() == 23000) {
        http_response_code(409);
        echo json_encode(["message" => "Email already exists"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Database operation failed"]);
    }

} catch (Throwable $e) {
    error_log("Registration error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode(["message" => "Registration service unavailable"]);
}
