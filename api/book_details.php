<?php
header("Content-Type: application/json");

$id = $_GET["id"] ?? "";

if ($id == "") {
    echo json_encode([
        "success" => false,
        "message" => "Book ID is required"
    ]);
    exit;
}

$url = "https://openlibrary.org" . $id . ".json";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode([
        "success" => false,
        "message" => curl_error($ch)
    ]);
    exit;
}

curl_close($ch);

$data = json_decode($response, true);

$description = "No description available";

if (isset($data["description"])) {
    if (is_array($data["description"])) {
        $description = $data["description"]["value"] ?? "No description available";
    } else {
        $description = $data["description"];
    }
}

echo json_encode([
    "success" => true,
    "book" => [
        "title" => $data["title"] ?? "No title",
        "description" => $description,
        "subjects" => $data["subjects"] ?? [],
        "first_publish_date" => $data["first_publish_date"] ?? "Unknown",
        "covers" => $data["covers"] ?? []
    ]
]);
?>