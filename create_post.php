<?php
include("config.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['username'])) {
    $username = mysqli_real_escape_string($db, $_SESSION['username']);
    $content = mysqli_real_escape_string($db, $_POST['content']);
    $image_url = mysqli_real_escape_string($db, $_POST['image_url']);

    $sql = "INSERT INTO user_posts (username, content, image_url) VALUES ('$username', '$content', '$image_url')";
    
    if (mysqli_query($db, $sql)) {
        echo "success";
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
?>