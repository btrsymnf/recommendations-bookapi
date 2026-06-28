<?php
session_start();
header("Content-Type: application/json");
include "db.php";

$user_id = $_SESSION["user_id"] ?? 1;

$sql = "SELECT keyword FROM search_history WHERE user_id = ? ORDER BY searched_at DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$keyword = "programming";

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $keyword = $row["keyword"];
}

$url = "https://openlibrary.org/search.json?q=" . urlencode($keyword) . "&limit=8";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$books = [];

if (isset($data["docs"])) {
    foreach ($data["docs"] as $book) {
        $cover = isset($book["cover_i"])
            ? "https://covers.openlibrary.org/b/id/" . $book["cover_i"] . "-M.jpg"
            : "https://via.placeholder.com/150x220?text=No+Cover";

        $books[] = [
            "book_id" => $book["key"] ?? "",
            "title" => $book["title"] ?? "No title",
            "author" => isset($book["author_name"]) ? implode(", ", $book["author_name"]) : "Unknown author",
            "year" => $book["first_publish_year"] ?? "Unknown",
            "cover" => $cover
        ];
    }
}

echo json_encode(["success" => true, "items" => $books]);
?>