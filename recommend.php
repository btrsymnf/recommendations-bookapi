<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recommendations</title>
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
    <h1>Recommended Books</h1>
    <div id="recommendations" class="grid"></div>
</div>

<script>
fetch("api/get_recommendations.php")
.then(res => res.json())
.then(data => {
    const box = document.getElementById("recommendations");

    data.items.forEach(book => {
        box.innerHTML += `
            <div class="book-card">
                <img src="${book.cover}">
                <h3>${book.title}</h3>
                <p>${book.author}</p>
                <p>${book.year}</p>
            </div>
        `;
    });
});
</script>

</body>
</html>