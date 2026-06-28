<?php
session_start();
header("Content-Type: application/json");
include "db.php";

$user_id = $_SESSION["user_id"] ?? 1;
$book_id = $_POST["book_id"] ?? "";
$title = $_POST["title"] ?? "";
$author = $_POST["author"] ?? "";
$cover = $_POST["cover"] ?? "";

if ($book_id == "" || $title == "") {
    echo json_encode(["success" => false, "message" => "Book information required"]);
    exit;
}

$check = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND book_id = ?");
$check->bind_param("is", $user_id, $book_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Book already in favorites"]);
    exit;
}

$sql = "INSERT INTO favorites (user_id, book_id, title, author, cover) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issss", $user_id, $book_id, $title, $author, $cover);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Book added to favorites"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to add favorite"]);
}
?>