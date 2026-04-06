<?php
// Include database connection
include("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $contact = htmlspecialchars($_POST["contact"]);
    $email = htmlspecialchars($_POST["email"]);
    $datetime = htmlspecialchars($_POST["datetime"]);
    $status = 'pending';

    $sql = "INSERT INTO appointments (name, contact, email, datetime, status) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $contact, $email, $datetime, $status);

    if ($stmt->execute()) {
        header("Location: thank_you.html");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
