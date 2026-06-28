<?php
session_start();
header("Content-Type: application/json");
include "db.php";

$user_id = $_SESSION["user_id"] ?? 0;

if ($user_id == 0) {
    echo json_encode([
        "success" => false,
        "message" => "User not logged in"
    ]);
    exit;
}

$real_name = trim($_POST["real_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($real_name == "" || $email == "") {
    echo json_encode([
        "success" => false,
        "message" => "Name and email are required"
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email format"
    ]);
    exit;
}

$check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$check->bind_param("si", $email, $user_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Email already used by another account"
    ]);
    exit;
}

if ($password != "") {
    $sql = "UPDATE users SET real_name = ?, email = ?, password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $real_name, $email, $password, $user_id);
} else {
    $sql = "UPDATE users SET real_name = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $real_name, $email, $user_id);
}

if ($stmt->execute()) {
    $_SESSION["real_name"] = $real_name;
    $_SESSION["email"] = $email;

    echo json_encode([
        "success" => true,
        "message" => "Profile updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to update profile"
    ]);
}
?>