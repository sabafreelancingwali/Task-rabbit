<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_id = $_SESSION['user_id'];
    $recipient_id = $_POST['recipient'];
    $message = $_POST['message'];
    $task_id = 1; // Placeholder, should be dynamic

    try {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, recipient_id, task_id, message) VALUES (:sender_id, :recipient_id, :task_id, :message)");
        $stmt->bindParam(':sender_id', $sender_id);
        $stmt->bindParam(':recipient_id', $recipient_id);
        $stmt->bindParam(':task_id', $task_id);
        $stmt->bindParam(':message', $message);
        $stmt->execute();
        header("Location: message.html");
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>