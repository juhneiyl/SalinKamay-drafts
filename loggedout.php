<?php
session_start();

$last_username = isset($_COOKIE['last_username']) ? htmlspecialchars($_COOKIE['last_username']) : "";
$last_fullname = isset($_COOKIE['last_fullname']) ? htmlspecialchars($_COOKIE['last_fullname']) : "";
$last_profile_pic = isset($_COOKIE['last_profile_pic']) ? $_COOKIE['last_profile_pic'] : "";

session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalinKamay</title>
    <link rel="stylesheet" href="loggedout.css">
</head>
<body>

<div class="lo-wrapper">

    <div class="lo-left">
    <a href="landing.php" class="lo-brand">Salin<span>Kamay</span></a>
    <div class="lo-left-body">
        <h1>Communication<br>goes beyond <span>words.</span></h1>
        <p>Come back and continue learning Filipino Sign Language with our community.</p>
    </div>
    <span class="lo-left-footer">© 2025 SalinKamay</span>
</div>

    <div class="lo-divider"></div>

    <div class="lo-right">
        <?php if (!empty($last_username)): ?>
        <div class="lo-profile-card">
            <div class="lo-avatar">
                <?php if (!empty($last_profile_pic)): ?>
                    <img src="<?php echo $last_profile_pic; ?>" alt="Profile">
                <?php else: ?>
                    <?php echo strtoupper(substr($last_username, 0, 2)); ?>
                <?php endif; ?>
            </div>
            <h3><?php echo $last_fullname ?: $last_username; ?></h3>
            <a href="login.php" class="lo-continue-btn">Continue</a>
            <a href="login.php" class="lo-other-btn">Use another account</a>
            <div class="lo-divider-line"></div>
            <a href="signup.php" class="lo-create-btn">Create new account</a>
        </div>
        <?php else: 
            header("Location: landing.php");
            exit();
        endif; ?>

        <p class="lo-brand-tag">SalinKamay ~ Made by Janelle ^^</p>
    </div>

</div>

</body>
</html>