<?php
session_start();
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $color = $_POST['color'];
    $student_id = $_SESSION['id']; // تأكد أن عندك id فالجلسة

    $stmt = $conn->prepare("INSERT INTO madate (student_id, nom, color) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $student_id, $nom, $color);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
    $conn->close();
}
?>
