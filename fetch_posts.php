<?php
session_start();
include("config.php");

$query = "SELECT p.*, up.profile_pic 
          FROM user_posts p 
          LEFT JOIN user_profiles up ON p.username = up.username 
          ORDER BY p.created_at DESC";

$result = mysqli_query($db, $query);
$posts = [];

while ($row = mysqli_fetch_assoc($result)) {
    $posts[] = $row;
}

header('Content-Type: application/json');
echo json_encode($posts);
?>