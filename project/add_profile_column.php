<?php
include 'includes/db_connection.php';


$check = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_pic'");
if ($check->num_rows == 0) {
    $sql = "ALTER TABLE users ADD COLUMN profile_pic VARCHAR(255) DEFAULT NULL";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'profile_pic' added successfully to users table.<br>";
    } else {
        echo "Error adding column: " . $conn->error;
    }
} else {
    echo "Column 'profile_pic' already exists in users table.";
}
?>