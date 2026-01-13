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

// Get saved planner state
$sql  = "SELECT data FROM planner_state WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["error" => "DB error"]);
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    // Return existing JSON (validate it's valid JSON first)
    $data = $row["data"];
    // If it's already a JSON string, validate it
    $decoded = json_decode($data, true);
    if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
        // Invalid JSON, return empty state
        echo json_encode([
            "tasks"     => [],
            "reminders" => [],
            "notes"     => ""
        ]);
    } else {
        echo $data;
    }
} else {
    // No data yet → return empty default state
    echo json_encode([
        "tasks"     => [],
        "reminders" => [],
        "notes"     => ""
    ]);
}

mysqli_stmt_close($stmt);
