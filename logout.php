<?php
session_start();
include("config.php");

$username = $_SESSION['username'] ?? "";

if (!empty($username)) {
    $q = mysqli_query($db, "SELECT fullname FROM user_profiles WHERE username='" . mysqli_real_escape_string($db, $username) . "'");
    $fullname = "";
    if ($q && mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        $fullname = $row['fullname'];
    }
    setcookie('last_username', $username, 0, "/");
    setcookie('last_fullname', $fullname, 0, "/");
}

session_unset();
session_destroy();
header("Location: loggedout.php");
exit();
?>