<?php
$output = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname = trim($_POST['fname']);
    $mname = trim($_POST['mname']);
    $lname = trim($_POST['lname']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $birthday = $_POST['birthday'];
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);

    if ($password === $confirm) {

        $fullname = "$fname $mname $lname";

        $output = "
        <div class='result-box'>
            <h3>Registration Successful</h3>
            <hr>
            <p><b>Full Name:</b> $fullname</p>
            <p><b>Username:</b> $username</p>
            <p><b>Password:</b> $password</p>
            <p><b>Date of Birth:</b> $birthday</p>
            <p><b>Email Address:</b> $email</p>
            <p><b>Contact Number:</b> $contact</p>
        </div>";

    } else {

        $output = "
        <div class='result-box'>
            <p class='error'><b>Error:</b> Passwords do not match.</p>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Module</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="background-image"></div>

<header>
    <h1>User Registration</h1>
</header>

<main>

    <h2>Personal Information</h2>

    <form method="POST">

        <label>First Name</label>
        <input type="text" name="fname" required>

        <label>Middle Name</label>
        <input type="text" name="mname" required>

        <label>Last Name</label>
        <input type="text" name="lname" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm" required>

        <label>Date of Birth</label>
        <input type="date" name="birthday" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Contact Number</label>
        <input type="text" name="contact" required>

        <input type="submit" name="submit" value="Register">

    </form>

    <?php echo $output; ?>

</main>

</body>
</html>