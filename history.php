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
    <title>History</title>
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
    <h1>Search History</h1>

    <table>
        <tr>
            <th>No</th>
            <th>Keyword</th>
            <th>Date/Time</th>
        </tr>
        <tbody id="history"></tbody>
    </table>
</div>

<script>
fetch("api/get_history.php")
.then(res => res.json())
.then(data => {
    const table = document.getElementById("history");

    data.data.forEach((item, index) => {
        table.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.keyword}</td>
                <td>${item.searched_at}</td>
            </tr>
        `;
    });
});
</script>

</body>
</html>