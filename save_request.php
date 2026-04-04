<?php
// save_request.php
header('Content-Type: application/json; charset=utf-8');
require 'config.php';

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!$input) { echo json_encode(['success'=>false,'error'=>'Invalid input']); exit; }

$name = isset($input['name']) ? trim($input['name']) : '';
$phone = isset($input['phone']) ? trim($input['phone']) : '';
$location = isset($input['location']) ? trim($input['location']) : '';
$message = isset($input['message']) ? trim($input['message']) : '';

if (!$name || !$phone) {
  echo json_encode(['success'=>false,'error'=>'Name and phone required']);
  exit;
}

if (!$mysqli || $mysqli->connect_errno) {
  // If DB isn't ready yet, return clear error (you'll set up DB after WAMP installs)
  echo json_encode(['success'=>false,'error'=>'DB not connected. Make sure database exists and config.php credentials are correct.']);
  exit;
}

$stmt = $mysqli->prepare("INSERT INTO alerts (name, phone, location, message) VALUES (?, ?, ?, ?)");
if (!$stmt) {
  echo json_encode(['success'=>false,'error'=>'Prepare failed: '.$mysqli->error]);
  exit;
}
$stmt->bind_param("ssss", $name, $phone, $location, $message);
if ($stmt->execute()) {
  echo json_encode(['success'=>true,'id'=>$stmt->insert_id]);
} else {
  echo json_encode(['success'=>false,'error'=>$stmt->error]);
}
$stmt->close();
$mysqli->close();
