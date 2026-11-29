<?php

require_once "mysqli-connect.php";

$sql = "CREATE TABLE guestbook (
    id INT AUTO_INCREMENT PRIMARY KEY,
    heading VARCHAR(1000),
    entry VARCHAR(8000),
    author VARCHAR(50),
    email VARCHAR(100),
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($db, $sql)) {
    echo "Table created.";
} else {
    echo "Error: " . mysqli_error($db);
}

mysqli_close($db);
?>