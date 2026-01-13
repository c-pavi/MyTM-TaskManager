<?php
session_start();
require_once "db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION["user_id"];

// Read raw JSON from JS
$raw = file_get_contents("php://input");
if (!$raw) {
    http_response_code(400);
    echo json_encode(["error" => "No data"]);
    exit;
}

// (Optional) validate JSON
$data = json_decode($raw, true);
if ($data === null) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON"]);
    exit;
}

// Save (insert or update) in planner_state
// Because user_id is PRIMARY KEY, this will overwrite existing row.
$sql = "
    INSERT INTO planner_state (user_id, data)
    VALUES (?, ?)
    ON DUPLICATE KEY UPDATE data = VALUES(data), updated_at = CURRENT_TIMESTAMP
";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode(["error" => "DB error"]);
    exit;
}

$json = json_encode($data);

mysqli_stmt_bind_param($stmt, "is", $user_id, $json);
$ok = mysqli_stmt_execute($stmt);

if ($ok) {
    echo json_encode(["status" => "saved"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to save"]);
}

mysqli_stmt_close($stmt);
