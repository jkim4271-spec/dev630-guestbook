<?php
// Validate given ID to proceed
if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Invalid entry ID.");
}

$id = intval($_GET["id"]);

if ($id <= 0) {
    die("Invalid entry ID.");
}

require_once "mysqli-connect.php";

// Update the selected entry when the form is submitted.
if (isset($_POST["Name"]) &&
    isset($_POST["Email"]) &&
    isset($_POST["Heading"]) &&
    isset($_POST["Comment"])) {

    $sql = "UPDATE guestbook SET
            heading = ?,
            entry = ?,
            author = ?,
            email = ?
            WHERE id = ?";

    $command = mysqli_prepare($db, $sql);

    // Bind values
    mysqli_stmt_bind_param(
        $command,
        "ssssi",
        $_POST["Heading"],
        $_POST["Comment"],
        $_POST["Name"],
        $_POST["Email"],
        $id
    );

    if (mysqli_stmt_execute($command)) {
        echo "<p>Entry changed.</p>";
        echo "<p><a href=\"gb-admin.php\">Back to overview</a></p>";
    } else {
        echo "Error: " . mysqli_error($db);
    }
}

// Rrepopulate the form,
$sql = "SELECT * FROM guestbook WHERE id = $id";
$result = mysqli_query($db, $sql);
$row = mysqli_fetch_object($result);

if (!$row) {
    mysqli_close($db);
    die("Entry not found.");
}

$Name = $row->author;
$Email = $row->email;
$Heading = $row->heading;
$Comment = $row->entry;

mysqli_close($db);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Guestbook</title>
</head>
<body>
    <h1>Guestbook</h1>

    <form method="post" action="">
        Name
        <input type="text" name="Name" value="<?php echo htmlspecialchars($Name); ?>"><br>

        Email address
        <input type="text" name="Email" value="<?php echo htmlspecialchars($Email); ?>"><br>

        Heading
        <input type="text" name="Heading" value="<?php echo htmlspecialchars($Heading); ?>"><br>

        Comment<br>
        <textarea cols="70" rows="10" name="Comment"><?php echo htmlspecialchars($Comment); ?></textarea><br>

        <input type="submit" name="Submit" value="Update">
    </form>
</body>
</html>