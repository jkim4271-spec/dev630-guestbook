<?php
require_once "db-config.php";

$db = mysqli_connect("localhost", "dev630_user", $dbPassword, "PHP");

if ($db) {
    echo "Connection successful.";
    mysqli_close($db);
} else {
    echo "Connection failed.";
}
?>