<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tasker = $_POST['tasker'];
    $task = $_POST['task'];
    $date = $_POST['date'];
    $hours = $_POST['hours'];
    $client_id = $_SESSION['user_id'];

    try {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = :tasker");
        $stmt->bindParam(':tasker', $tasker);
        $stmt->execute();
        $tasker_id = $stmt->fetchColumn();

        $stmt = $conn->prepare("SELECT id, budget FROM tasks WHERE title = :task");
        $stmt->bindParam(':task', $task);
        $stmt->execute();
        $task_data = $stmt->fetch(PDO::FETCH_ASSOC);
        $task_id = $task_data['id'];
        $total_amount = $task_data['budget'];

        $stmt = $conn->prepare("INSERT INTO bookings (task_id, tasker_id, client_id, booking_date, hours, total_amount) VALUES (:task_id, :tasker_id, :client_id, :booking_date, :hours, :total_amount)");
        $stmt->bindParam(':task_id', $task_id);
        $stmt->bindParam(':tasker_id', $tasker_id);
        $stmt->bindParam(':client_id', $client_id);
        $stmt->bindParam(':booking_date', $date);
        $stmt->bindParam(':hours', $hours);
        $stmt->bindParam(':total_amount', $total_amount);
        $stmt->execute();

        $booking_id = $conn->lastInsertId();
        $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_status) VALUES (:booking_id, :amount, 'Completed')");
        $stmt->bindParam(':booking_id', $booking_id);
        $stmt->bindParam(':amount', $total_amount);
        $stmt->execute();

        header("Location: message.html");
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>