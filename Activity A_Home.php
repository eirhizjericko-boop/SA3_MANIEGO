<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="background-image"></div>

<header>
    <h1>Cookie Login Module</h1>
</header>

<main>

    <h2>Welcome!</h2>

    <div class="result-box">
        <p>You have successfully logged in.</p>
        <p><strong>Username:</strong> <?php echo $_SESSION['username']; ?></p>
    </div>

    <form action="Activity A_Logout.php" method="POST">
    <input type="submit" value="Logout">
   </form>

</main>

</body>
</html>