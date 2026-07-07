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
    background: linear-gradient(135deg, #D8B4FE, #B2DFFC);
    background-size: cover;
    background-attachment: fixed;
    color: #333; /* Ensure text is readable against the gradient */
    font-family: 'Arial', sans-serif;
}
.about{
    margin: 8%;
}

    </style>
</head>
<body>
<?php include('nav1.php'); ?>
    <!-- <div id="content-wrapper"> -->
    <div class="main">
        <!-- Navigation -->
        
        <!-- About Section -->
        <section id="about" class="about">
            <div class="container">
                <h2>About Us</h2>
                <p>🌟 Welcome to Hobbies Community! 🌟
We believe that hobbies aren’t just pastimes—they’re the heart of creativity, joy, and growth! Whether you’re a 🎨 painter, a 🛠️ DIY enthusiast, a 📚 bookworm, or a 🌱 plant lover, our community is built for YOU.Our platform is dedicated to bringing people together through shared interests and hobbies... <h3>What We Offer</h3>💡 Discover Your Passion: Find a variety of hobbies to explore, from 🧵 crafting to 🍳 cooking to 🤖 tech tinkering.
💬 Connect with Others: Share ideas, ask questions, and grow together in our friendly community.
🎉 Workshops & Challenges: Participate in fun events and learn from the best.
📈 Track Your Journey: Showcase your achievements and watch your skills flourish.  <h3>Our Mission</h3>
🚀 To Inspire, Connect, and Empower! 🚀
Our goal is to create a space where hobbyists of all kinds can:
✨ Explore new interests.
🤝 Connect with like-minded individuals.
🌱 Grow their skills and share their passions.  <h3>Our Vision</h3>   🌍 A vibrant world of hobbyists, united by creativity! 🌍
We dream of a global community where everyone can nurture their passions, learn something new, and celebrate the joy of hobbies together.</p>
            </div>
        </section>
    </div>
    <!-- </div> -->

    <!-- <script src="script.js"></script> -->
</body>
</html>
