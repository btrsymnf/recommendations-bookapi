<?php
session_start();
header("Content-Type: application/json");
include "db.php";

$user_id = $_SESSION["user_id"] ?? 1;

$sql = "SELECT * FROM search_history WHERE user_id = ? ORDER BY searched_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(["success" => true, "data" => $data]);
?>