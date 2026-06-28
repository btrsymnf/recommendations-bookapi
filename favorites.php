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
    <title>Favorites</title>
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
    <h1>Favorite Books</h1>
    <div id="favorites" class="grid"></div>
</div>

<script>
fetch("api/get_favorites.php")
.then(res => res.json())
.then(data => {
    const box = document.getElementById("favorites");

    if(data.data.length === 0){
        box.innerHTML = "<p>No favorites yet.</p>";
        return;
    }

    data.data.forEach(book => {
        box.innerHTML += `
            <div class="book-card">
                <img src="${book.cover}">
                <h3>${book.title}</h3>
                <p>${book.author}</p>
                <button onclick="deleteFavorite(${book.id})">Delete</button>
            </div>
        `;
    });
});

function deleteFavorite(id){
    const formData = new FormData();
    formData.append("id", id);

    fetch("api/delete_favorite.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        location.reload();
    });
}
</script>

</body>
</html>