<?php
$db = mysqli_connect("localhost", "dev630_user", "password", "PHP");

if ($db) {
    echo "Connection successful.";
    mysqli_close($db);
} else {
    echo "Connection failed.";
}
?>