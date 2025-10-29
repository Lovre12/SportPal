<?php
// Contact page. Provides a simple contact form so users can reach the site
// administrators. The form does not submit anywhere at the moment – you can
// extend this page to email submissions or store them in a database.

session_start();
$pageTitle = 'SportPal – Contact';
include 'partials/header.php';
?>

    <section style="margin-top:1rem;">
        <h1>Contact Us</h1>
        <p>If you have any questions, feedback or suggestions we'd love to hear
            from you. Fill out the form below and we'll get back to you as soon
            as possible.</p>
        <form method="post" style="max-width:500px;">
            <div class="form-group">
                <label for="contactName">Name</label>
                <input type="text" id="contactName" name="contactName" required>
            </div>
            <div class="form-group">
                <label for="contactEmail">Email</label>
                <input type="email" id="contactEmail" name="contactEmail" required>
            </div>
            <div class="form-group">
                <label for="contactMessage">Message</label>
                <textarea id="contactMessage" name="contactMessage" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn-register">Send Message</button>
        </form>
    </section>

<?php include 'partials/footer.php'; ?>