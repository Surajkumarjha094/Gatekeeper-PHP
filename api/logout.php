
<?php

session_start();
header("Content-Type: application/json");

if (isset($_SESSION["user_id"])) {

    $_SESSION = [];

    session_destroy();

    echo json_encode([
        "message" => "Logout successful"
    ]);

} else {

    http_response_code(401);

    echo json_encode([
        "message" => "User is not logged in"
    ]);
}
