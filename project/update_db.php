<?php
include 'includes/db_connection.php';


$check = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
if ($check->num_rows == 0) {
    $sql = "ALTER TABLE users ADD COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'status' added successfully.<br>";

        $conn->query("UPDATE users SET status='approved' WHERE role='admin'");

    } else {
        echo "Error adding column: " . $conn->error;
    }
} else {
    echo "Column 'status' already exists.";
}
?>