<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Book API System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-body">

<div class="login-box">
    <h1>📚 Book API System</h1>
    <p>Online Book Search and Recommendation System</p>

    <form id="loginForm">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p id="message"></p>

    <a href="register.php">Create new account</a>

    <div class="demo">
        Email: anis@gmail.com<br>
        Password: 12345
    </div>
</div>

<script>
document.getElementById("loginForm").addEventListener("submit", function(e){
    e.preventDefault();

    fetch("api/login.php", {
        method: "POST",
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            window.location.href = "dashboard.php";
        } else {
            document.getElementById("message").innerText = data.message;
        }
    });
});
</script>

</body>
</html>