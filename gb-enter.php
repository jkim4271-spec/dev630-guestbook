<!DOCTYPE html>
<html>
<head>
    <title>Guestbook</title>
</head>
<body>
    <h1>Guestbook</h1>

    <?php
    // Verify all required fields are submitted to proceed.
    if (isset($_POST["Name"]) &&
        isset($_POST["Email"]) &&
        isset($_POST["Heading"]) &&
        isset($_POST["Comment"])) {

        require_once "mysqli-connect.php";

        // placeholders
        $sql = "INSERT INTO guestbook
                (heading, entry, author, email)
                VALUES (?, ?, ?, ?)";

        $command = mysqli_prepare($db, $sql);

        // Bind values.
        mysqli_stmt_bind_param(
            $command,
            "ssss", // as String for the four values
            $_POST["Heading"],
            $_POST["Comment"],
            $_POST["Name"],
            $_POST["Email"]
        );

        if (mysqli_stmt_execute($command)) {
            $id = mysqli_insert_id($db); // auto-generated ID to link to the new entry added
            echo "Entry added. <a href=\"gb-edit.php?id=$id\">Edit</a>";
        } else {
            echo "Error: " . mysqli_error($db);
        }

        mysqli_close($db);
    }
    ?>

    <form method="post" action="">
        Name <input type="text" name="Name"><br>
        Email address <input type="text" name="Email"><br>
        Heading <input type="text" name="Heading"><br>
        Comment<br>
        <textarea cols="70" rows="10" name="Comment"></textarea><br>
        <input type="submit" name="Submit" value="Submit">
    </form>
</body>
</html>