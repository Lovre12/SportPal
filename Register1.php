<?php

if (isset($_POST['register'])) {
    $FirstName = $_POST["first"];
    $LastName = $_POST["last"];
    $Gender = $_POST["gender"];
    $Email = $_POST["email"];
    $Password = $_POST["pass"];
    $Password_Repeat = $_POST["pass_repeat"];
    $Age = $_POST["age"];

    // Check if passwords match
    if ($Password !== $Password_Repeat) {
        echo '<script>alert("Passwords do not match")</script>';
        exit();
    }
    $HashedPassword = password_hash($Password, PASSWORD_DEFAULT);

    // Initialize Location and Sport as empty arrays
    $Location = [];
    $Sport = [];

    // Handle the Location and Sport arrays
    if (isset($_POST['location'])) {
        $Location = $_POST['location'];
    }

    if (isset($_POST['sports'])) {
        $Sport = $_POST['sports'];
    }

    // Convert arrays to comma-separated strings
    $Location = implode(', ', $Location);
    $Sport = implode(', ', $Sport);

    // Database connection
    $conn = new mysqli("localhost", "root", "", "sport");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $insert = ""; // Initialize $insert here

    // Check if a file is uploaded
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $target_directory = "images1/"; // Change this to the desired directory path
        $target_file = $target_directory . basename($_FILES['profile_picture']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if the uploaded file is an image
        $check = getimagesize($_FILES['profile_picture']['tmp_name']);
        if ($check !== false) {
            // Move the uploaded file to the specified directory
            move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file);
            // Store the file path in the database
            $insert .= ", ProfilePicture='$target_file'";
        } else {
            echo '<script>alert("File is not an image.")</script>';
            exit();
        }
    }

    // Complete the SQL query
    $insert = "INSERT INTO SportUser (Firstname, SurName, Gender, Email, pass, Age, Residence, preferred_sports";
    if (isset($target_file)) {
        $insert .= ", ProfilePicture";
    }
    $insert .= ") VALUES ('$FirstName', '$LastName', '$Gender', '$Email', '$HashedPassword', '$Age', '$Location', '$Sport'";
    if (isset($target_file)) {
        $insert .= ", '$target_file'";
    }
    $insert .= ")";

    // Execute the query
    if (mysqli_query($conn, $insert)) {
        echo "<script> console.log('Inserted')</script>";
        header("Location: StartPage.html");
        exit();
    } else {
        echo "<script> console.log('error')</script>";
    }

    // Close the database connection
    $conn->close();
}
?>



<?php
// Start a session for registration. If the user is already logged in
// redirect them to the main page – they shouldn't register again.
session_start();
if (isset($_SESSION['user'])) {
    header('Location: MainPage.php');
    exit();
}

// Set the page title and include the shared header. The header prints
// the opening <html>, <head> and <body> elements.
$pageTitle = 'SportPal – Register';
include 'partials/header.php';
?>

    <div class="page-auth">
        <h2 class="reg_title">Register</h2>
        <form method="post" class="register-form" enctype="multipart/form-data">
            <div class="form-group">
                <label for="first">First Name</label>
                <input type="text" id="first" name="first" required>
            </div>
            <div class="form-group">
                <label for="last">Last Name</label>
                <input type="text" id="last" name="last" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <div style="display: flex; gap: 1rem; margin-top: 0.25rem;">
                    <label><input type="radio" name="gender" value="Male" required> Male</label>
                    <label><input type="radio" name="gender" value="Female" required> Female</label>
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="pass">Password</label>
                <input type="password" id="pass" name="pass" required>
            </div>
            <div class="form-group">
                <label for="pass_repeat">Repeat Password</label>
                <input type="password" id="pass_repeat" name="pass_repeat" required>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" required>
            </div>
            <div class="form-group">
                <label for="profile_picture">Profile Picture</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            </div>
            <div class="form-group">
                <label for="location">Location</label>
                <select name="location[]" id="location" multiple required>
                    <option value="Split">Split</option>
                    <option value="Zagreb">Zagreb</option>
                    <option value="Zadar">Zadar</option>
                </select>
            </div>
            <div class="form-group">
                <label for="sports">Preferred Sports</label>
                <select name="sports[]" id="sports" multiple required>
                    <option value="Tennis">Tennis</option>
                    <option value="Football">Football</option>
                    <option value="Badminton">Badminton</option>
                </select>
            </div>
            <button type="submit" name="register" class="btn-register">Register</button>
        </form>
        <a href="StartPage.html" class="btn-back">Back</a>
    </div>

    <?php
    // The registration form processing logic remains unchanged from the original
    // script above this HTML. It will run when the form is submitted.
    ?>

<?php
// Close the page by including the shared footer.
include 'partials/footer.php';
?>