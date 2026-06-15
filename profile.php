<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);
include("config.php");

$fullname = $username;
$profile_pic = "";
$cover_photo = "";
$bio = "No bio added yet.";
$category = "Hearing";

$profile_query = "SELECT * FROM user_profiles WHERE username = '" . mysqli_real_escape_string($db, $username) . "'";
$profile_result = mysqli_query($db, $profile_query);

if ($profile_result && mysqli_num_rows($profile_result) > 0) {
    $profile_row = mysqli_fetch_assoc($profile_result);
    $fullname = htmlspecialchars($profile_row['fullname']);
    $bio = htmlspecialchars($profile_row['bio']);
    $category = htmlspecialchars($profile_row['category']);
    $profile_pic = $profile_row['profile_pic'];
    $cover_photo = $profile_row['cover_photo'];
}

$posts_query = "SELECT * FROM user_posts WHERE username = '" . mysqli_real_escape_string($db, $username) . "' ORDER BY created_at DESC";
$posts_result = mysqli_query($db, $posts_query);
$posts = [];
while ($row = mysqli_fetch_assoc($posts_result)) {
    $posts[] = $row;
}
$post_count = count($posts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>

<header class="profile-header">
    <a href="index.php" class="coz-brand">Salin<span>Kamay</span></a>
    <a href="logout.php" class="switch-btn">Logout</a>
</header>

<div class="profile-wrapper">

    <div class="profile-cover-banner">
        <?php if (!empty($cover_photo)): ?>
            <img src="<?php echo $cover_photo; ?>" alt="Cover">
        <?php endif; ?>
    </div>

    <div class="profile-info-card">

        <div class="profile-avatar-wrap">
            <div class="profile-avatar-circle">
                <?php if (!empty($profile_pic)): ?>
                    <img src="<?php echo $profile_pic; ?>" alt="Avatar">
                <?php else: ?>
                    <?php echo strtoupper(substr($username, 0, 2)); ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="profile-details">
            <div class="profile-name-row">
                <h1><?php echo $fullname; ?></h1>
                <a href="editprofile.php" class="edit-profile-btn">Edit Profile</a>
            </div>
            <span class="profile-handle">@<?php echo strtolower($username); ?>_</span>
            <p class="profile-bio"><?php echo $bio; ?></p>
            <div class="profile-meta-row">
                <span class="profile-meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle>
                    </svg>
                    <?php echo $category; ?>
                </span>
            </div>
        </div>

        <div class="profile-stats-row">
            <div class="profile-stat">
                <span class="stat-val"><?php echo $post_count; ?></span>
                <span class="stat-lbl">Posts</span>
            </div>
            <div class="profile-stat">
                <span class="stat-val">0</span>
                <span class="stat-lbl">Followers</span>
            </div>
            <div class="profile-stat">
                <span class="stat-val">0</span>
                <span class="stat-lbl">Following</span>
            </div>
        </div>

    </div>

    <div class="profile-posts-section">
        <h2 class="section-title">My Posts</h2>

        <?php if (empty($posts)): ?>
            <div class="no-posts-msg">You haven't posted anything yet. <a href="index.php">Go post something!</a></div>
        <?php else: ?>
            <div class="posts-grid">
                <?php foreach ($posts as $post): ?>
                <div class="profile-post-card">
                    <div class="profile-post-header">
                        <div class="profile-post-avatar">
                            <?php if (!empty($profile_pic)): ?>
                                <img src="<?php echo $profile_pic; ?>" alt="Avatar">
                            <?php else: ?>
                                <?php echo strtoupper(substr($username, 0, 2)); ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h4><?php echo $fullname; ?></h4>
                            <span><?php echo date('M d, Y h:i A', strtotime($post['created_at'])); ?></span>
                        </div>
                    </div>
                    <p class="profile-post-content"><?php echo htmlspecialchars($post['content']); ?></p>
                    <?php if (!empty($post['image_url']) && strpos($post['image_url'], 'data:image') === 0): ?>
                        <div class="profile-post-image">
                            <img src="<?php echo $post['image_url']; ?>" alt="Post Image">
                        </div>
                    <?php endif; ?>
                    <div class="profile-post-footer">
                        <span class="post-date-badge"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>