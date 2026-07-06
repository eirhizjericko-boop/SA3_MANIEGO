<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}

$username = $_SESSION['username'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($result);

$message = "";

if (isset($_POST['reset'])) {

    $current = $_POST['current'];
    $newpass = $_POST['newpass'];
    $renewpass = $_POST['renewpass'];

    if ($current != $user['password']) {

        $message = "Current password is incorrect.";

    } elseif ($newpass != $renewpass) {

        $message = "New Password and Re-enter Password do not match.";

    } else {

        mysqli_query(
            $conn,
            "UPDATE users
            SET password='$newpass'
            WHERE username='$username'"
        );

        $message = "Password Updated Successfully!";

        $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        $user = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Information Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="background-image"></div>

<header>
    <h1>User Information Form</h1>
</header>

<main>


    <h2>Welcome,
        <?php
        echo $user['firstname'] . " " .
             $user['middlename'] . " " .
             $user['lastname'];
        ?>
    </h2>

    <div class="result-box">

        <p><strong>Username:</strong> <?php echo $user['username']; ?></p>

        <p><strong>Birthday:</strong> <?php echo $user['birthday']; ?></p>

        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>

        <p><strong>Contact Number:</strong> <?php echo $user['contact']; ?></p>

    </div>
    
    <div class="logout-container">
    <a href="Logout.php" class="logout-btn">Logout</a>
    </div>

    <hr>

    <h3>Reset Password</h3>

    <form method="POST">

        <label>Current Password</label>
        <input type="password" name="current" required>

        <label>New Password</label>
        <input type="password" name="newpass" required>

        <label>Confirm New Password</label>
        <input type="password" name="renewpass" required>

        <input type="submit" name="reset" value="Reset Password">

    </form>

    <p class="error"><?php echo $message; ?></p>

</main>

</body>
</html>