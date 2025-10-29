<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    // Redirect to the login page if the user is not logged in
    header("Location: login.php");
    exit();
}

// Assuming $user contains the logged-in user data
$user = $_SESSION['user'];

// Check if filter options are provided via POST request
if (isset($_POST['age']) || isset($_POST['location']) || isset($_POST['gender'])) {
    // Sanitize the input to prevent SQL injection
    $age = isset($_POST['age']) ? intval($_POST['age']) : '';
    $location = isset($_POST['location']) ? htmlspecialchars($_POST['location']) : '';
    $gender = isset($_POST['gender']) ? htmlspecialchars($_POST['gender']) : '';

    // Construct the SQL query based on provided filter options
    $sql = "SELECT * FROM SportUser WHERE Email <> '{$user['Email']}'";

    // Add age condition to the query
    if (!empty($age)) {
        $sql .= " AND Age = $age";
    }

    // Add location condition to the query
    if (!empty($location)) {
        $sql .= " AND Residence = '$location'";
    }

    // Add gender condition to the query
    if (!empty($gender)) {
        $sql .= " AND Gender = '$gender'";
    }

    // Execute the query
    $conn = new mysqli("localhost", "root", "", "sport");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo '<div class="user-cards">'; // Start user-cards container
        while ($row = $result->fetch_assoc()) {
            // Check if the user has a profile picture
            $profilePicture = !empty($row['ProfilePicture']) ? $row['ProfilePicture'] : 'default.jpg';

            $sportIcon = '';
            switch ($row['preferred_sports']) {
                case 'Tennis':
                    $sportIcon = '<i class="material-icons">sports_tennis</i>';
                    break;
                case 'Football':
                    $sportIcon = '<i class="material-icons">sports_soccer</i>';
                    break;
                case 'Badminton':
                    $sportIcon = '<i class="material-icons">sports_badminton</i>';
                    break;
                // Add more cases for other sports if needed
                default:
                    $sportIcon = '<i class="material-icons">sports</i>';
            }

            // Display user data in the format matching the second HTML file
            echo '<div class="user-card">';
            echo '<div class="user-image" style="background-image: url(' . $profilePicture . ');"></div>';
            echo '<div class="user-details">';
            echo '<p class="user-name">' . $row['FirstName'] . ' ' . $row['SurName'] . '</p>';
            echo '<p class="user-residence">' . $row['Residence'] . '</p>';
            echo '<p class="user-sport">' . $sportIcon . '</p>';
            echo '<button class="message-btn" onclick="openMessageForm(\'' . $row['Email'] . '\')">Message</button>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>'; // Close user-cards container
    } else {
        echo '<p>No matching users found.</p>';
    }

    // Close the database connection
    $conn->close();
} else {
    echo '<p>No filter options provided.</p>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filtered Users</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
       
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .user-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .user-card {
            border: 2px solid grey;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        .user-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-size: cover;
            background-position: center;
        }

        .user-details {
            padding: 15px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .user-name,
        .user-residence,
        .user-sport {
            font-size: 16px;
            margin: 3px 0;
        }

        .message-btn {
            padding: 8px 16px;
            background-color: blue;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
        }

        .message-btn:hover {
            background-color: darkblue;
            transform: scale(1.1);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            width: 60%;
            max-width: 400px;
            text-align: center;
            position: relative;
        }

        .modal-content button {
            padding: 10px 20px;
            margin: 10px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            background-color: #333;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .modal-content button:hover {
            background-color: #555;
        }

        .close {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 30px;
            color: grey;
            transition: 0.3s;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div id="messageFormModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeMessageForm()">&times;</span>
            <h2>Send Message</h2>
            <form id="messageForm" onsubmit="sendMessage(); return false;">
                <label for="messageRecipient">Recipient:</label>
                <input type="text" id="messageRecipient" name="recipient" readonly>
                <textarea name="message" placeholder="Write your message..." rows="4" required></textarea>
                <button type="submit">Send</button>
            </form>
        </div>
    </div>

    <script>
        function openMessageForm(recipientEmail) {
            document.getElementById('messageRecipient').value = recipientEmail;
            document.getElementById('messageFormModal').style.display = 'block';
        }

        function sendMessage() {
            var formData = new FormData(document.getElementById('messageForm'));
            fetch('send_message.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Message sent successfully.');
                        closeMessageForm();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function closeMessageForm() {
            document.getElementById('messageFormModal').style.display = 'none';
        }
    </script>

</body>

</html>