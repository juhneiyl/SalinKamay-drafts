<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: signup.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("config.php");
    
    $fullname = mysqli_real_escape_string($db, $_POST['fullname']);
    $birthday = mysqli_real_escape_string($db, $_POST['birthday']);
    $bio = mysqli_real_escape_string($db, $_POST['bio']);
    $pronouns = mysqli_real_escape_string($db, $_POST['pronouns']);
    $category = mysqli_real_escape_string($db, $_POST['category']);
    
    $profile_pic = isset($_POST['profile_pic_data']) ? mysqli_real_escape_string($db, $_POST['profile_pic_data']) : "";
    $cover_photo = isset($_POST['cover_photo_data']) ? mysqli_real_escape_string($db, $_POST['cover_photo_data']) : "";

    $db_username = mysqli_real_escape_string($db, $_SESSION['username']);

    $check_query = "SELECT * FROM user_profiles WHERE username='$db_username'";
    $check_result = mysqli_query($db, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $sql = "UPDATE user_profiles SET 
                fullname='$fullname', 
                birthday='$birthday', 
                pronouns='$pronouns', 
                category='$category', 
                bio='$bio', 
                profile_pic='$profile_pic', 
                cover_photo='$cover_photo' 
                WHERE username='$db_username'";
    } else {
        $sql = "INSERT INTO user_profiles (username, fullname, birthday, pronouns, category, bio, profile_pic, cover_photo) 
                VALUES ('$db_username', '$fullname', '$birthday', '$pronouns', '$category', '$bio', '$profile_pic', '$cover_photo')";
    }

    if (mysqli_query($db, $sql)) {
        $_SESSION['fullname'] = $fullname;
        $_SESSION['category'] = $category;
        
        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to save profile details: " . mysqli_error($db);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Your Profile</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="split-container">
    <div class="form-side">
        <div class="card setup-card">
            <h2 style="text-align: center;">Set Up Your Profile</h2>
            <p class="card-subtitle" style="text-align: center; margin-bottom: 24px;">Welcome to SalinKamay, <strong><?php echo $username; ?></strong>! Let's build your identity.</p>

            <form method="POST" id="profileForm">
                
                <input type="hidden" name="profile_pic_data" id="profilePicData">
                <input type="hidden" name="cover_photo_data" id="coverPhotoData">

                <div class="upload-section">
                    <div class="cover-dropzone" onclick="document.getElementById('coverInput').click()">
                        <img id="coverPreview" style="display: none;" src="" alt="Cover Preview">
                        <div class="cover-dropzone-inner" id="coverUploadPlaceholder">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                            <p style="font-weight: 700;">Upload Cover Photo</p>
                            <p style="font-size: 0.7rem; opacity: 0.6;">Recommended: 1200 x 400</p>
                        </div>
                    </div>
                    <input type="file" id="coverInput" accept="image/*" style="display: none;" onchange="previewImage(this, 'coverPreview', 'coverUploadPlaceholder', 'coverPhotoData')">

                    <div class="avatar-overlap-wrapper">
                        <div class="avatar-dropzone" onclick="document.getElementById('avatarInput').click()">
                            <img id="avatarPreview" style="display: none;" src="" alt="Avatar Preview">
                            <div id="avatarUploadPlaceholder" style="text-align: center; color: var(--primary-yellow);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle>
                                </svg>
                            </div>
                        </div>
                        <input type="file" id="avatarInput" accept="image/*" style="display: none;" onchange="previewImage(this, 'avatarPreview', 'avatarUploadPlaceholder', 'profilePicData')">
                    </div>
                </div>

                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" required>
                </div>

                <div class="form-group">
                    <label for="birthday">Birthday</label>
                    <input type="date" id="birthday" name="birthday" required style="color-scheme: dark;">
                </div>

                <div class="form-group">
                    <label for="pronouns">Pronouns</label>
                    <select id="pronouns" name="pronouns" required>
                        <option value="" disabled selected>Select pronouns</option>
                        <option value="He/Him">He / Him</option>
                        <option value="She/Her">She / Her</option>
                        <option value="They/Them">They / Them</option>
                        <option value="Prefer not to say">Prefer not to say</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <div class="category-grid">
                        <div class="category-card" onclick="selectCategory('Deaf', this)">
                            <input type="radio" id="catDeaf" name="category" value="Deaf" required>
                            <h4>Deaf / Hard of Hearing</h4>
                            <p>For native signers and community practice leaders</p>
                        </div>
                        <div class="category-card" onclick="selectCategory('Hearing', this)">
                            <input type="radio" id="catHearing" name="category" value="Hearing" required>
                            <h4>Hearing / Learner</h4>
                            <p>For students, family, allies, and sign language lovers</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="3" placeholder="Tell us about yourself, why you are learning FSL, or how you want to connect..." required></textarea>
                </div>

                <?php if(!empty($error)): ?>
                    <p class="error">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <?php echo $error; ?>
                    </p>
                <?php endif; ?>

                <button type="submit" style="margin-top: 20px;">Save and Enter SalinKamay</button>
            </form>
        </div>
    </div>

</div>

<script>
    function selectCategory(val, cardElement) {
        document.querySelectorAll('.category-card').forEach(card => card.classList.remove('selected'));
        
        if(val === 'Deaf') {
            document.getElementById('catDeaf').checked = true;
        } else {
            document.getElementById('catHearing').checked = true;
        }
        
        cardElement.classList.add('selected');
    }

    function previewImage(input, previewId, placeholderId, dataFieldId) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImg = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);
                const dataField = document.getElementById(dataFieldId);
                
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
                if(placeholder) {
                    placeholder.style.display = 'none';
                }
                
                dataField.value = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }
</script>

</body>
</html>