<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $text = trim($_POST["text"] ?? "");

    if ($text === "") {
        echo "No text received.";
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO robot_state (command) VALUES (?)"
    );

    $stmt->bind_param("s", $text);

    if ($stmt->execute()) {
        echo "Command saved successfully!";
    } else {
        echo "Error saving command: " . $stmt->error;
    }

    $stmt->close();

} else {
    echo "Invalid request.";
}

?>