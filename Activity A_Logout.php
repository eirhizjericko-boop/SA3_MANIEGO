<?php
session_start();

session_destroy();

header("Location: Activity A_Login.php");
exit();
?>