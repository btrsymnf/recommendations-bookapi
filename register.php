<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-body">

<div class="login-box">
    <h1>Register</h1>

    <form id="registerForm">
        <input type="text" name="real_name" placeholder="Real Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <p id="message"></p>
    <a href="index.php">Back to login</a>
</div>

<script>
document.getElementById("registerForm").addEventListener("submit", function(e){
    e.preventDefault();

    fetch("api/register.php", {
        method: "POST",
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("message").innerText = data.message;
        if(data.success){
            setTimeout(() => window.location.href = "index.php", 1000);
        }
    });
});
</script>

</body>
</html>