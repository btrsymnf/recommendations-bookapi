<?php
session_start();
header("Content-Type: application/json");
include "db.php";

$user_id = $_SESSION["user_id"] ?? 1;
$id = $_POST["id"] ?? "";

if ($id == "") {
    echo json_encode(["success" => false, "message" => "Favorite ID required"]);
    exit;
}

$sql = "DELETE FROM favorites WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Favorite deleted"]);
} else {
    echo json_encode(["success" => false, "message" => "Delete failed"]);
}
?>