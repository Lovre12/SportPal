<?php
// About page. Provides a brief description of the SportPal platform and its
// mission. Uses the shared header and footer for consistent layout.

session_start();
$pageTitle = 'SportPal – About';
include 'partials/header.php';
?>

    <section style="margin-top:1rem;">
        <h1>About SportPal</h1>
        <p>SportPal is a community-driven platform that connects people who share
            a passion for sports. Whether you're looking for a partner to play
            tennis with, a local football match or a friendly badminton rally,
            SportPal helps you find like-minded individuals in your area.</p>
        <p>Our goal is to make it easy to meet new friends, improve your skills
            and stay active through sport. Create an account, set up your
            preferences and start matching with players today.</p>
    </section>

<?php include 'partials/footer.php'; ?>