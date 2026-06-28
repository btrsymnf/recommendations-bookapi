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
    <title>About</title>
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

<div class="container card">
    <h1>About Project</h1>

    <p><strong>Project Title:</strong> Online Book Search and Recommendation System</p>
    <p><strong>Subject:</strong> ICT651 - System Integration and Architecture</p>
    <p><strong>System Type:</strong> Web-API Based Application</p>

    <h2>Group Members</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Student Number</th>
            <th>Task</th>
        </tr>
        <tr>
            <td>ANIS AMIRA BINTI RUSMAN</td>
            <td>2024342823</td>
            <td>Login and UI Design</td>
        </tr>
        <tr>
            <td>NUR AINA BATRISYIA BINTI ABD MANAF</td>
            <td>2024757781</td>
            <td>Book Search and API Integration</td>
        </tr>
        <tr>
            <td>AMIRAH SYAFIQAH BINTI MOHD FARISH</td>
            <td>2024567235</td>
            <td>Database and Favorites</td>
        </tr>
    </table>
</div>

</body>
</html>