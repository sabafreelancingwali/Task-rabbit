<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $budget = $_POST['budget'];
    $location = $_POST['location'];

    try {
        $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, category, description, budget, location) VALUES (:user_id, :title, :category, :description, :budget, :location)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':budget', $budget);
        $stmt->bindParam(':location', $location);
        $stmt->execute();
        header("Location: index.html");
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>