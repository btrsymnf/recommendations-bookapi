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
    <title>Dashboard</title>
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
    <h2>Hello, <?php echo $_SESSION["real_name"]; ?>!</h2>

    <div class="card">
        <h2>Search Books</h2>
        <form id="searchForm">
            <input type="text" id="keyword" placeholder="Search title, author, or ISBN" required>
            <button type="submit">Search</button>
        </form>
    </div>

    <div id="results" class="grid"></div>
</div>

<script src="assets/app.js"></script>

</body>
</html>