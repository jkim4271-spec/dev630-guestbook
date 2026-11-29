<!DOCTYPE html>
<html>
<head>
    <title>Guestbook</title>
</head>
<body>
    <h1>Guestbook</h1>

    <?php
    require_once "mysqli-connect.php";

    // Retrieve all entries. Newest first.
    $sql = "SELECT * FROM guestbook ORDER BY date DESC";
    $result = mysqli_query($db, $sql);

    while ($row = mysqli_fetch_object($result)) {
        printf(
            "<p><a href=\"mailto:%s\">%s</a> wrote on/at %s:</p>
            <h3>%s</h3>
            <p>%s</p><hr />",
            urlencode($row->email),
            htmlspecialchars($row->author),
            htmlspecialchars(date("Y-m-d, H:i", strtotime($row->date))),
            htmlspecialchars($row->heading),
            nl2br(htmlspecialchars($row->entry))
        );
    }

    mysqli_close($db);
    ?>
</body>
</html>