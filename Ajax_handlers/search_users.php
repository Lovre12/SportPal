<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filtered Users</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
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

        hr {
            margin: 5px 0;
            border-color: #ddd;
        }
    </style>
</head>

<body>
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

    // Check if the search query is provided via POST request
    if (isset($_POST['query'])) {
        // Sanitize the input to prevent SQL injection
        $searchQuery = htmlspecialchars($_POST['query']);

        // Connect to the database
        $conn = new mysqli("localhost", "root", "", "sport");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Construct the SQL query to search for users by their name
        $query = "SELECT * FROM SportUser WHERE CONCAT(FirstName, ' ', SurName) LIKE '%$searchQuery%' AND Email <> '{$user['Email']}' ";

        if (empty($searchQuery)) {
            $query = "SELECT * FROM SportUser WHERE preferred_sports = '{$user['preferred_sports']}' AND Email <> '{$user['Email']}' ";
        }
        // Execute the query
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            echo '<ul class="user-cards">';
            while ($row = $result->fetch_assoc()) {
                // Display user card
                echo '<li class="user-card">';
                echo '<div class="user-image" style="background-image: url(' . getUserImage($row['ProfilePicture']) . ');"></div>';
                echo '<div class="user-details">';
                echo '<p class="user-name">' . $row['FirstName'] . ' ' . $row['SurName'] . '</p>';
                echo '<p class="user-residence">' . $row['Residence'] . '</p>';
                echo '<p class="user-sport">' . getSportIcon($row['preferred_sports']) . '</p>';
                echo '<button class="message-btn" onclick="openMessageForm(\'' . $row['Email'] . '\')">Message</button>';
                echo '</div>';
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>No matching users found.</p>';
        }

        // Close the database connection
        $conn->close();
    } else {
        echo '<p>No search query provided.</p>';
    }

    // Function to get user image URL with default fallback
    function getUserImage($profilePicture)
    {
        return !empty($profilePicture) ? $profilePicture : 'default.jpg';
    }

    // Function to get sport icon based on preferred sport
    function getSportIcon($preferredSport)
    {
        switch ($preferredSport) {
            case 'Tennis':
                return '<i class="material-icons">sports_tennis</i>';
            case 'Football':
                return '<i class="material-icons">sports_soccer</i>';
            case 'Badminton':
                return '<i class="material-icons">sports_badminton</i>';
            default:
                return '<i class="material-icons">sports</i>';
        }
    }
    ?>

    <script>
        // JavaScript functions remain unchanged as per your original script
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