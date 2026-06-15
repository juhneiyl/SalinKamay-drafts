<?php
include("config.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['username'])) {
    $id = mysqli_real_escape_string($db, $_POST['id']);
    $username = $_SESSION['username'];

    $sql = "DELETE FROM user_posts WHERE id = '$id' AND username = '$username'";
    
    if (mysqli_query($db, $sql)) {
        echo "success";
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
?>