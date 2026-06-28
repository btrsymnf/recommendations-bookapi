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
    <title>Profile</title>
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
        <a href="profile.php">Profile</a>
        <a href="about.php">About</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card profile-card">
        <h1>Update Profile</h1>

        <form id="profileForm">
            <label>Full Name</label>
            <input type="text" name="real_name" value="<?php echo htmlspecialchars($_SESSION["real_name"]); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION["email"]); ?>" required>

            <label>New Password</label>
            <input type="password" name="password" placeholder="Leave blank if you do not want to change password">

            <button type="submit">Update Profile</button>
        </form>

        <p id="profileMessage"></p>
    </div>
</div>

<script>
document.getElementById("profileForm").addEventListener("submit", function(e) {
    e.preventDefault();

    fetch("api/update_profile.php", {
        method: "POST",
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("profileMessage").innerText = data.message;

        if (data.success) {
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        }
    })
    .catch(() => {
        document.getElementById("profileMessage").innerText = "Server error";
    });
});
</script>

</body>
</html>