<?php
session_start();
header("Content-Type: application/json");
include "db.php";

$keyword = trim($_GET["keyword"] ?? "");
$user_id = $_SESSION["user_id"] ?? 1;

if ($keyword == "") {
    echo json_encode(["success" => false, "message" => "Keyword required"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO search_history (user_id, keyword) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $keyword);
$stmt->execute();

$url = "https://openlibrary.org/search.json?q=" . urlencode($keyword) . "&limit=12";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["success" => false, "message" => curl_error($ch)]);
    exit;
}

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