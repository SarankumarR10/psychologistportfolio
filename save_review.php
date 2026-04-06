<?php
// save_review.php

include("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST['name']);
    $review = htmlspecialchars($_POST['review']);
    $rating = (int) $_POST['rating'];

    $sql = "INSERT INTO reviews (name, review, rating) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $name, $review, $rating);

    if ($stmt->execute()) {
        header("Location: thank_you.html");
        exit;
    } else {
        echo "Error saving review: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
