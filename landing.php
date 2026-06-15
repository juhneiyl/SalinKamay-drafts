<?php
session_start();
if(isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalinKamay</title>
    <link rel="stylesheet" href="landing.css">
</head>
<body>

<header>
    <a href="landing.php" class="brand">Salin<span>Kamay</span></a>
    <nav>
        <a href="#about">About</a>
        <a href="login.php">Log In</a>
        <a href="signup.php" class="join-btn">Join</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-inner">
        <h1>Learn. Connect. Sign.</h1>
        <p>A free space for Filipino Sign Language learning and an inclusive community where communication goes beyond words.</p>
        <div class="hero-btns">
            <a href="signup.php" class="btn-yellow">Explore FSL</a>
            <a href="signup.php" class="btn-ghost">Join Community</a>
        </div>
    </div>
</section>

<section class="features" id="features">
    <h2>What Makes SalinKamay Different</h2>
    <div class="cards">

        <div class="fcard">
            <div class="fcard-bar"></div>
            <div>
                <h4>Free Learning</h4>
                <p>Access Filipino Sign Language lessons without barriers or payment walls.</p>
            </div>
        </div>

        <div class="fcard">
            <div class="fcard-bar"></div>
            <div>
                <h4>Inclusive Community</h4>
                <p>A safe space for Deaf and hearing individuals to connect and learn together.</p>
            </div>
        </div>

        <div class="fcard">
            <div class="fcard-bar"></div>
            <div>
                <h4>Modern Learning</h4>
                <p>Simple, engaging, and accessible design for better learning experience.</p>
            </div>
        </div>

    </div>
</section>

<section class="bottom-cta" id="about">
    <h2>Ready to wave your hand to the world?</h2>
    <p>Join thousands of learners and Deaf community members on SalinKamay.</p>
    <a href="signup.php" class="btn-yellow">Get Started - It's Free!</a>
</section>

<footer>
    <p>© 2025 SalinKamay · Made for the Filipino Deaf Community</p>
</footer>

</body>
</html>