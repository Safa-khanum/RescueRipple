<?php
require 'config.php';
header('Content-Type: application/json');

// returns counts per day for the last 14 days
$data = [];
if ($mysqli && !$mysqli->connect_errno) {
  $sql = "
    SELECT DATE(created_at) as d, COUNT(*) as c
    FROM alerts
    WHERE created_at >= DATE_SUB(CURRENT_DATE, INTERVAL 14 DAY)
    GROUP BY DATE(created_at)
    ORDER BY DATE(created_at)
  ";
  $res = $mysqli->query($sql);
  while ($r = $res->fetch_assoc()) $data[] = $r;
}

echo json_encode($data);
