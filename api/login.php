<?php
session_start();
header("Content-Type: application/json");
include "db.php";

$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($email == "" || $password == "") {
    echo json_encode(["success" => false, "message" => "Email and password required"]);
    exit;
}

$sql = "SELECT * FROM users WHERE email = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["real_name"] = $user["real_name"];
    $_SESSION["email"] = $user["email"];

    echo json_encode([
        "success" => true,
        "message" => "Login successful",
        "user" => $user
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Invalid login"]);
}
?>