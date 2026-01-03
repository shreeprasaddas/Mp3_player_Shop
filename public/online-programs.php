<?php
require_once('../includes/header.php');
?>

<main class="container">
    <section class="programs-hero" style="padding:60px 0; text-align:center;">
        <h1>Online Programs</h1>
        <p>Explore our online courses and programs designed to help you get the most out of your audio devices.</p>
    </section>

    <section class="programs-list" style="padding:40px 0;">
        <div class="grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px;">
            <div class="card">
                <h3>Audio Fundamentals</h3>
                <p>Understand audio formats, codecs, and how to get the best sound.</p>
                <a href="#" class="btn">Learn More</a>
            </div>
            <div class="card">
                <h3>Music Production 101</h3>
                <p>Introductory course on creating and editing music for the web and devices.</p>
                <a href="#" class="btn">Learn More</a>
            </div>
            <div class="card">
                <h3>Hardware Maintenance</h3>
                <p>Keep your MP3 players and accessories in top shape with easy maintenance tips.</p>
                <a href="#" class="btn">Learn More</a>
            </div>
        </div>
    </section>

    <section class="cta" style="padding:40px 0; text-align:center;">
        <h2>Want to run a program with us?</h2>
        <a href="contact.php" class="btn">Contact Us</a>
    </section>
</main>

<?php require_once('../includes/footer.php'); ?>
