<?php
// Start the session and immediately redirect authenticated users to the
// main page. Keeping authenticated users out of the login screen prevents
// confusion when they click back or refresh the page.
session_start();
if (isset($_SESSION['user'])) {
    header('Location: MainPage.php');
    exit();
}

// Process the login form submission. Only do this when the request is a POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $loginFirstName = $_POST['login_first'];
    $loginLastName = $_POST['login_last'];
    $loginPassword = $_POST['login_pass'];

    $conn = new mysqli('localhost', 'root', '', 'sport');
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    // Use prepared statements to avoid SQL injection. Note: Surname in the DB
    // column name is case sensitive in some environments; adjust as needed.
    $stmt = $conn->prepare('SELECT * FROM sportuser WHERE FirstName = ? AND SurName = ?');
    $stmt->bind_param('ss', $loginFirstName, $loginLastName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $storedPassword = $row['pass'];

        if (password_verify($loginPassword, $storedPassword)) {
            // Generate a unique user ID (you can use a function or database value)
            $userID = bin2hex(random_bytes(16));

            // Store user data in the session, including the generated user ID
            $_SESSION['user_id'] = $userID;
            $_SESSION['user'] = $row;

            header('Location: MainPage.php');
            exit();
        } else {
            $_SESSION['error'] = 'Incorrect password.';
        }
    } else {
        $_SESSION['error'] = 'User not found.';
    }

    $stmt->close();
    $conn->close();
}

// Set the page title and include the shared header. The header prints
// everything up to the opening <main> tag.
$pageTitle = 'SportPal – Login';
include 'partials/header.php';
?>

    <div class="page-auth">
        <h2>Login</h2>
        <form method="post">
            <div class="form-group">
                <label for="login_first">First Name</label>
                <input type="text" id="login_first" name="login_first" required>
            </div>
            <div class="form-group">
                <label for="login_last">Last Name</label>
                <input type="text" id="login_last" name="login_last" required>
            </div>
            <div class="form-group">
                <label for="login_pass">Password</label>
                <input type="password" id="login_pass" name="login_pass" required>
            </div>
            <?php
            // Display any error messages stored in the session.
            if (isset($_SESSION['error'])) {
                echo '<p style="color:red; margin-bottom:1rem;">' . htmlspecialchars($_SESSION['error']) . '</p>';
                unset($_SESSION['error']);
            }
            ?>
            <button type="submit" name="login" class="btn-register">Login</button>
            <a href="StartPage.html" class="btn-back">Back</a>
        </form>
    </div>

<?php
// Include the shared footer which closes the HTML document.
include 'partials/footer.php';
?>