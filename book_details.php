<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"] ?? "";
$title = $_GET["title"] ?? "";
$author = $_GET["author"] ?? "";
$cover = $_GET["cover"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Details</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="navbar">
    <h2>📚 Book API System</h2>
    <div>
        <a href="dashboard.php">Search</a>
        <a href="favorites.php">Favorites</a>
        <a href="recommend.php">Recommendations</a>
        <a href="history.php">History</a>
        <a href="about.php">About</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card detail-card">
        <div class="detail-layout">
            <img id="detailCover" src="<?php echo htmlspecialchars($cover); ?>" alt="Book Cover">

            <div>
                <h1 id="detailTitle"><?php echo htmlspecialchars($title); ?></h1>
                <p><strong>Author:</strong> <span id="detailAuthor"><?php echo htmlspecialchars($author); ?></span></p>
                <p><strong>First Publish Date:</strong> <span id="publishDate">Loading...</span></p>

                <h3>Description</h3>
                <p id="description">Loading description...</p>

                <h3>Subjects</h3>
                <p id="subjects">Loading subjects...</p>

                <button onclick="addFavoriteFromDetail()">Add Favorite</button>
            </div>
        </div>
    </div>
</div>

<script>
const bookId = "<?php echo addslashes($id); ?>";
const bookTitle = "<?php echo addslashes($title); ?>";
const bookAuthor = "<?php echo addslashes($author); ?>";
const bookCover = "<?php echo addslashes($cover); ?>";

fetch("api/book_details.php?id=" + encodeURIComponent(bookId))
.then(res => res.json())
.then(data => {
    if (!data.success) {
        document.getElementById("description").innerText = data.message;
        return;
    }

    document.getElementById("publishDate").innerText = data.book.first_publish_date;
    document.getElementById("description").innerText = data.book.description;

    if (data.book.subjects && data.book.subjects.length > 0) {
        document.getElementById("subjects").innerText =
            data.book.subjects.slice(0, 15).join(", ");
    } else {
        document.getElementById("subjects").innerText = "No subjects available";
    }
});

function addFavoriteFromDetail() {
    const formData = new FormData();

    formData.append("book_id", bookId);
    formData.append("title", bookTitle);
    formData.append("author", bookAuthor);
    formData.append("cover", bookCover);

    fetch("api/add_favorite.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
    });
}
</script>

</body>
</html>