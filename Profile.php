<?php
// Profile page for logged in users. Presents account information, a simple
// editing interface and lists received and sent requests. The page uses the
// shared header and footer partials to provide a consistent navigation and
// styling across the site.

session_start();

// Ensure the user is authenticated. If not, redirect to the login page. Any
// leftover error stored in the session is logged to the console before
// redirecting.
if (!isset($_SESSION['user'])) {
    if (isset($_SESSION['error'])) {
        echo '<script>console.error("' . addslashes($_SESSION['error']) . '");</script>';
        unset($_SESSION['error']);
    }
    header('Location: Login.php');
    exit();
}

$user = $_SESSION['user'];

// Page title used by the header partial
$pageTitle = 'SportPal – Profile';
include 'partials/header.php';
?>

    <!-- Profile overview -->
    <div class="profile-data" style="text-align:center;margin-top:1rem;">
        <div class="profile-picture" style="height:125px;width:125px;border-radius:50%;overflow:hidden;margin:0 auto;">
            <?php if (!empty($user['ProfilePicture'])): ?>
                <img src="<?= htmlspecialchars($user['ProfilePicture']) ?>" alt="Profile" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
                <img src="default.jpg" alt="Default profile" style="width:100%;height:100%;object-fit:cover;">
            <?php endif; ?>
        </div>
        <h3 style="margin-top:0.5rem;"><?= htmlspecialchars($user['FirstName']) ?> <?= htmlspecialchars($user['SurName']) ?></h3>
        <div style="margin-top:0.5rem;">
            <button class="btn" onclick="openEditProfileModal()">Edit Profile</button>
            <a class="btn btn-secondary" href="logout.php">Logout</a>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div id="editProfileModal" class="edit-profile-modal" style="display:none;">
        <div class="edit-profile-modal-content" style="background-color:var(--bg);border:1px solid var(--border);padding:1rem;border-radius:0.5rem;max-width:500px;margin:10% auto;">
            <span class="edit-profile-close" onclick="closeEditProfileModal()" style="float:right;cursor:pointer;font-size:1.5rem;">&times;</span>
            <h2 style="margin-bottom:1rem;">Edit Profile</h2>
            <form id="editProfileForm">
                <div class="form-group">
                    <label for="editFirstName">First Name</label>
                    <input type="text" id="editFirstName" name="editFirstName" value="<?= htmlspecialchars($user['FirstName']) ?>">
                </div>
                <div class="form-group">
                    <label for="editLastName">Last Name</label>
                    <input type="text" id="editLastName" name="editLastName" value="<?= htmlspecialchars($user['SurName']) ?>">
                </div>
                <div class="form-group">
                    <label for="editAge">Age</label>
                    <input type="number" id="editAge" name="editAge" value="<?= htmlspecialchars($user['Age']) ?>">
                </div>
                <div class="form-group">
                    <label for="editLocation">Location</label>
                    <select id="editLocation" name="editLocation">
                        <option value="Split" <?= $user['Residence'] === 'Split' ? 'selected' : '' ?>>Split</option>
                        <option value="Zagreb" <?= $user['Residence'] === 'Zagreb' ? 'selected' : '' ?>>Zagreb</option>
                        <option value="Zadar" <?= $user['Residence'] === 'Zadar' ? 'selected' : '' ?>>Zadar</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editSport">Preferred Sport</label>
                    <?php $preferred = array_map('trim', explode(',', $user['preferred_sports'])); ?>
                    <select id="editSport" name="editSport">
                        <option value="Football" <?= in_array('Football', $preferred) ? 'selected' : '' ?>>Football</option>
                        <option value="Tennis" <?= in_array('Tennis', $preferred) ? 'selected' : '' ?>>Tennis</option>
                        <option value="Badminton" <?= in_array('Badminton', $preferred) ? 'selected' : '' ?>>Badminton</option>
                    </select>
                </div>
                <button type="button" class="btn" onclick="applyEditProfileChanges()">Apply</button>
            </form>
        </div>
    </div>

    <!-- Tabs for user information and messages -->
    <div id="tabs" style="margin-top:2rem;">
        <ul>
            <li><a href="#about">About</a></li>
            <li><a href="#received">Received Requests</a></li>
            <li><a href="#sent">Sent Requests</a></li>
        </ul>
        <div id="about">
            <p><strong>Age:</strong> <?= htmlspecialchars($user['Age']) ?></p>
            <p><strong>Residence:</strong> <?= htmlspecialchars($user['Residence']) ?></p>
            <p><strong>Preferred sport/sports:</strong> <?= htmlspecialchars($user['preferred_sports']) ?></p>
        </div>
        <div id="received">
            <div class="messages">
                <?php
                $conn = new mysqli('localhost', 'root', '', 'sport');
                if ($conn->connect_error) {
                    die('Connection failed: ' . $conn->connect_error);
                }
                $recipientEmail = $conn->real_escape_string($user['Email']);
                $query = "SELECT * FROM messages WHERE recipientEmail = '$recipientEmail'";
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="message">';
                        echo '<p><strong>From:</strong> ' . htmlspecialchars($row['senderEmail']) . '</p>';
                        echo '<p><strong>Date of play:</strong> ' . htmlspecialchars($row['messageDate']) . '</p>';
                        echo '<p><strong>Time of play:</strong> ' . htmlspecialchars($row['messageTime']) . '</p>';
                        echo '<p><strong>Location:</strong> ' . htmlspecialchars($row['messageLocation']) . '</p>';
                        echo '<p><strong>Message:</strong> ' . htmlspecialchars($row['messageContent']) . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No messages found.</p>';
                }
                $conn->close();
                ?>
            </div>
        </div>
        <div id="sent">
            <div class="messages">
                <?php
                $conn = new mysqli('localhost', 'root', '', 'sport');
                if ($conn->connect_error) {
                    die('Connection failed: ' . $conn->connect_error);
                }
                $senderEmail = $conn->real_escape_string($user['Email']);
                $query = "SELECT * FROM messages WHERE senderEmail = '$senderEmail'";
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="message">';
                        echo '<p><strong>To:</strong> ' . htmlspecialchars($row['recipientEmail']) . '</p>';
                        echo '<p><strong>Date of play:</strong> ' . htmlspecialchars($row['messageDate']) . '</p>';
                        echo '<p><strong>Time of play:</strong> ' . htmlspecialchars($row['messageTime']) . '</p>';
                        echo '<p><strong>Location:</strong> ' . htmlspecialchars($row['messageLocation']) . '</p>';
                        echo '<p><strong>Message:</strong> ' . htmlspecialchars($row['messageContent']) . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No messages found.</p>';
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>

    <!-- jQuery UI for tabs. We include scripts here because the header partial
         doesn't load them. You could move these into a dedicated script file
         if desired. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
    <script>
        $(function () {
            $('#tabs').tabs();
        });
        function openEditProfileModal() {
            document.getElementById('editProfileModal').style.display = 'block';
        }
        function closeEditProfileModal() {
            document.getElementById('editProfileModal').style.display = 'none';
        }
        function applyEditProfileChanges() {
            var formData = new FormData(document.getElementById('editProfileForm'));
            fetch('filters/update_profile.php', {
                method: 'POST',
                body: formData
            }).then(response => response.json()).then(data => {
                if (data.success) {
                    alert('Changes have been made successfully.');
                    location.reload();
                } else {
                    alert('Error updating profile: ' + data.message);
                }
            }).catch(error => {
                console.error('Error:', error);
            });
        }
    </script>

<?php
// Close the page with the shared footer partial.
include 'partials/footer.php';
?>