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
$success_msg = "";
$error_msg = "";

$profile_query = "SELECT * FROM user_profiles WHERE username = '" . mysqli_real_escape_string($db, $username) . "'";
$profile_result = mysqli_query($db, $profile_query);
$profile_exists = false;

if ($profile_result && mysqli_num_rows($profile_result) > 0) {
    $profile_row = mysqli_fetch_assoc($profile_result);
    $fullname = htmlspecialchars($profile_row['fullname']);
    $bio = htmlspecialchars($profile_row['bio']);
    $category = htmlspecialchars($profile_row['category']);
    $profile_pic = $profile_row['profile_pic'];
    $cover_photo = $profile_row['cover_photo'];
    $profile_exists = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['delete_account'])) {
        mysqli_query($db, "DELETE FROM user_posts WHERE username = '" . mysqli_real_escape_string($db, $username) . "'");
        mysqli_query($db, "DELETE FROM user_profiles WHERE username = '" . mysqli_real_escape_string($db, $username) . "'");
        mysqli_query($db, "DELETE FROM users WHERE username = '" . mysqli_real_escape_string($db, $username) . "'");
        session_destroy();
        header("Location: login.php");
        exit();
    }

    $new_fullname = mysqli_real_escape_string($db, $_POST['fullname']);
    $new_bio = mysqli_real_escape_string($db, $_POST['bio']);
    $new_category = mysqli_real_escape_string($db, $_POST['category']);

    $new_profile_pic = $profile_pic;
    if (!empty($_POST['profile_pic_base64'])) {
        $new_profile_pic = $_POST['profile_pic_base64'];
    }

    $new_cover_photo = $cover_photo;
    if (!empty($_POST['cover_photo_base64'])) {
        $new_cover_photo = $_POST['cover_photo_base64'];
    }

    if ($profile_exists) {
        $sql = "UPDATE user_profiles SET fullname='$new_fullname', bio='$new_bio', category='$new_category', profile_pic='$new_profile_pic', cover_photo='$new_cover_photo' WHERE username='" . mysqli_real_escape_string($db, $username) . "'";
    } else {
        $sql = "INSERT INTO user_profiles (username, fullname, bio, category, profile_pic, cover_photo) VALUES ('" . mysqli_real_escape_string($db, $username) . "', '$new_fullname', '$new_bio', '$new_category', '$new_profile_pic', '$new_cover_photo')";
    }

    if (mysqli_query($db, $sql)) {
        $success_msg = "Profile updated successfully!";
        $fullname = htmlspecialchars($new_fullname);
        $bio = htmlspecialchars($new_bio);
        $category = htmlspecialchars($new_category);
        $profile_pic = $new_profile_pic;
        $cover_photo = $new_cover_photo;
        $profile_exists = true;
    } else {
        $error_msg = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="editprofile.css">
</head>
<body>

<header class="profile-header">
    <a href="index.php" class="coz-brand">Salin<span>Kamay</span></a>
    <a href="profile.php" class="switch-btn">← Back to Profile</a>
</header>

<div class="editprofile-wrapper">
    <div class="editprofile-card">
        <h2>Edit Profile</h2>

        <?php if ($success_msg): ?>
            <div id="successToast">
                <div class="toast-bar"></div>
                <div class="toast-content">
                    <strong>Success!</strong>
                    <span>Profile updated successfully!</span>
                </div>
            </div>
    <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form method="POST" id="editProfileForm">

            <div class="form-section">
                <label>Cover Photo</label>
                <div class="cover-preview" id="coverPreview">
                    <?php if (!empty($cover_photo)): ?>
                        <img src="<?php echo $cover_photo; ?>" id="coverPreviewImg" alt="Cover">
                    <?php else: ?>
                        <img src="" id="coverPreviewImg" alt="Cover" style="display:none;">
                    <?php endif; ?>
                    <div class="cover-overlay" onclick="document.getElementById('coverInput').click()">
                        <span>Change Cover Photo</span>
                    </div>
                </div>
                <input type="file" id="coverInput" accept="image/*" style="display:none;" onchange="previewCover(this)">
                <input type="hidden" name="cover_photo_base64" id="coverBase64" value="">
            </div>

            <div class="form-section avatar-section">
                <label>Profile Picture</label>
                <div class="avatar-preview" onclick="document.getElementById('avatarInput').click()">
                    <?php if (!empty($profile_pic)): ?>
                        <img src="<?php echo $profile_pic; ?>" id="avatarPreviewImg" alt="Avatar">
                    <?php else: ?>
                        <span id="avatarInitials"><?php echo strtoupper(substr($username, 0, 2)); ?></span>
                        <img src="" id="avatarPreviewImg" alt="Avatar" style="display:none;">
                    <?php endif; ?>
                    <div class="avatar-overlay">
                   <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="rgb(234, 179, 8)" viewBox="0 0 24 24" >
                    <path d="M19.67 2.61c-.81-.81-2.14-.81-2.95 0L3.38 15.95c-.13.13-.22.29-.26.46l-1.09 4.34c-.08.34.01.7.26.95.19.19.45.29.71.29.08 0 .16 0 .24-.03l4.34-1.09c.18-.04.34-.13.46-.26L21.38 7.27c.81-.81.81-2.14 0-2.95L19.66 2.6ZM6.83 19.01l-2.46.61.61-2.46 9.96-9.94 1.84 1.84zM19.98 5.86 18.2 7.64 16.36 5.8l1.78-1.78s.09-.03.12 0l1.72 1.72s.03.09 0 .12"></path>
                    </svg>
                </div>
                </div>
                <input type="file" id="avatarInput" accept="image/*" style="display:none;" onchange="previewAvatar(this)">
                <input type="hidden" name="profile_pic_base64" id="avatarBase64" value="">
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" value="<?php echo $fullname; ?>" placeholder="Your full name" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category">
                    <option value="Deaf" <?php echo $category === 'Deaf' ? 'selected' : ''; ?>>Deaf</option>
                    <option value="Learner" <?php echo $category === 'Learner' ? 'selected' : ''; ?>>Learner</option>
                </select>
            </div>

            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio" rows="3" placeholder="Tell something about yourself..."><?php echo $bio; ?></textarea>
            </div>

            <button type="submit" class="save-btn">Save Changes</button>
        </form>

        <div class="danger-zone">
            <h3>Danger Zone</h3>
            <p>Once you delete your account, all your posts and data will be permanently removed.</p>
            <form method="POST" onsubmit="return confirm('Are you sure? This cannot be undone!');">
                <input type="hidden" name="delete_account" value="1">
                <button type="submit" class="delete-btn">Delete My Account</button>
            </form>
        </div>

    </div>
</div>

<script>
    function previewAvatar(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarBase64').value = e.target.result;
                const img = document.getElementById('avatarPreviewImg');
                img.src = e.target.result;
                img.style.display = 'block';
                const initials = document.getElementById('avatarInitials');
                if (initials) initials.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    }

    function previewCover(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('coverBase64').value = e.target.result;
                const img = document.getElementById('coverPreviewImg');
                img.src = e.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
 
</script>
<script>
    const toast = document.getElementById('successToast');
    if (toast) {
        setTimeout(() => toast.remove(), 3000);
    }
</script>
</body>
</html>