<?php
session_start();

if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];

    $recipientEmail = $_POST['recipientEmail'];
    $messageDate = $_POST['messageDate'];
    $messageTime = $_POST['messageTime'];
    $messageLocation = $_POST['messageLocation'];
    $messageContent = $_POST['messageContent'];

    $conn = new mysqli("localhost", "root", "", "sport");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = "INSERT INTO messages (senderEmail, recipientEmail, messageDate, messageTime, messageLocation, messageContent) 
              VALUES ('{$user['Email']}', '$recipientEmail', '$messageDate', '$messageTime', '$messageLocation', '$messageContent')";

    if ($conn->query($query) === TRUE) {
        echo "Message sent successfully.";
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }

    $conn->close();
} else {
    echo "User not logged in.";
}
?>