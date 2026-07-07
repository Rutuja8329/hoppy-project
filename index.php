<?php
session_start(); // Make sure the session is started
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Transition Example</title>
    <link rel="stylesheet" href="css/styles.css">
    <!-- <link rel="stylesheet" href="css/pageflip.css"> -->
    <style>
    body {
        background: url("./assets/headphones-pencil-case-near-lunchbox.jpg") no-repeat center center fixed;
        background-size: cover;
        background-blend-mode: darken;
        color: #fff; 
    }

    
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5); 
        z-index: -1;
    }
</style>
</head>
<body>
<?php include('nav1.php'); ?>
    <!-- <div id="content-wrapper"> -->
    <div class="main">
        
        <!--navigation-bar-->
     
        <section id="home" class="hero">
            <div class="container">
                <h2>Connect. Share. Grow.</h2>
                <p>Join our virtual community and explore your hobbies with like-minded individuals...</p>
                <div class="cta-container">
                    <a href="hobbies.php" class="btn">Explore Hobbies</a>
                    <a href="community.php" class="btn">Join the Community</a>
                </div>
            </div>
        </section>
    </div>
    <!-- </div> -->
    <section id="contact" class="contact">
        <h2>Contact Us</h2>
        <form action="https://forms.gle/your-google-form-link" method="post" target="_blank">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            <button type="submit">Submit</button>
        </form>
        <div class="social-icons">
            <a href="https://www.instagram.com" target="_blank">Instagram</a>
            <a href="https://www.facebook.com" target="_blank">Facebook</a>
            <a href="https://www.linkedin.com" target="_blank">LinkedIn</a>
        </div>
    </section>
    <!-- <script src="script.js"></script> -->
</body>
</html>

