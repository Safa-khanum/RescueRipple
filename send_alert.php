<?php
// send_alert.php — receives JSON, saves to DB, SIMULATES SMS (no Twilio)

header("Content-Type: application/json; charset=utf-8");
require "config.php";

// Read JSON body
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode(["success" => false, "error" => "Invalid JSON body"]);
    exit;
}

$name     = trim($data["name"]     ?? "");
$phone    = trim($data["phone"]    ?? "");
$location = trim($data["location"] ?? "");
$message  = trim($data["message"]  ?? "");

if ($name === "" || $phone === "" || $message === "") {
    echo json_encode(["success" => false, "error" => "Missing required fields"]);
    exit;
}

// 1) SAVE TO DATABASE
$alert_id = null;
try {
    if (!isset($conn)) {
        if (isset($mysqli)) {
            $conn = $mysqli;
        } else {
            throw new Exception("DB connection not found.");
        }
    }

    $stmt = $conn->prepare("INSERT INTO alerts (name, phone, location, message) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssss", $name, $phone, $location, $message);
    $stmt->execute();
    $alert_id = $stmt->insert_id;
    $stmt->close();
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "error"   => "DB error: " . $e->getMessage()
    ]);
    exit;
}

// 2) SIMULATED SMS LOG (local file only)
$logLine = sprintf(
    "[%s] Simulated SMS to %s | %s | Sender: %s | Location: %s\n",
    date("Y-m-d H:i:s"),
    $phone,
    $message,
    $name,
    $location
);
file_put_contents(__DIR__ . "/sms_log.txt", $logLine, FILE_APPEND);

// 3) RETURN CLEAN JSON
echo json_encode([
    "success"   => true,
    "simulated" => true,
    "alert_id"  => $alert_id
]);
?>
