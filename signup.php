<?php

include("config.php");
session_start();

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = mysqli_real_escape_string($db, $_POST['username']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = mysqli_real_escape_string($db, $_POST['role']);

    if($password != $confirm){

        $error = "Passwords do not match.";

    }else{

        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($db, $check);

        if(mysqli_num_rows($result) > 0){

            $error = "Email already exists.";

        }else{

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(username,email,password,role)
                    VALUES('$username','$email','$hashedPassword','$role')";

            if(mysqli_query($db,$sql)){

                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;

                header("Location: create-profile.php");
                exit();

            }else{

                $error = "Registration failed.";

            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="split-container">

    <div class="form-side">
        <div class="card">
            <h2>Create Account</h2>
            <p class="card-subtitle">Register a new profile to connect and learn.</p>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a unique username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Verify password" required>
                </div>

                <div class="form-group">
                    <label for="role">User Role</label>
                    <select id="role" name="role" required>
                        <option value="" disabled selected>Select your role</option>
                        <option value="Deaf">Deaf</option>
                        <option value="Learner">Learner</option>
                    </select>
                </div>

                <?php if(!empty($error)): ?>
                    <p class="error">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <?php echo $error; ?>
                    </p>
                <?php endif; ?>

                <button type="submit">Create Account</button>
            </form>

            <p class="redirect-text">
                Already have an account?
                <a href="login.php">Sign In</a>
            </p>
        </div>

        <div class="form-footer">
            <a href="#">Terms and Services</a>
            <span>Have a problem? Contact us at <a href="mailto:jxnrhian@gmail.com">jxnrhian@gmail.com</a></span>
        </div>
    </div>

</div>

</body>
</html>