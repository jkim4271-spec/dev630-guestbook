<?php
require_once "db-config.php";

$db = mysqli_connect("localhost", "dev630_user", $dbPassword, "PHP");

if (!$db) {
    die("Connection failed.");
}
?>