<?php
require_once "mysqli-connect.php";

$id = null;

// Validate and convert the given ID to Int
if (isset($_GET["id"])) {
    if (!ctype_digit($_GET["id"]) || intval($_GET["id"]) <= 0) {
        die("Invalid entry ID.");
    }

    $id = intval($_GET["id"]);
}

if ($id === null) { // No entry selected
    // Display all entries, allowing delete or edit.
    $sql = "SELECT * FROM guestbook ORDER BY date DESC";
    $result = mysqli_query($db, $sql);

    while ($row = mysqli_fetch_object($result)) {
        printf(
            "<p><b>
            <a href=\"gb-admin.php?id=%s\">Delete</a> -
            <a href=\"gb-edit.php?id=%s\">Edit</a>
            </b></p>
            <p><a href=\"mailto:%s\">%s</a> wrote on/at %s:</p>
            <h3>%s</h3><p>%s</p><hr />",
            urlencode($row->id),
            urlencode($row->id),
            urlencode($row->email),
            htmlspecialchars($row->author),
            htmlspecialchars(date("Y-m-d, H:i", strtotime($row->date))),
            htmlspecialchars($row->heading),
            nl2br(htmlspecialchars($row->entry))
        );
    }
} elseif (!isset($_GET["ok"])) { // Entry selected
    // Confirming...
    echo "<a href=\"gb-admin.php?id=$id&ok=1\">Really delete?</a>";
} else {
    // Deletion confirmed. Remove the selected entry.
    $sql = "DELETE FROM guestbook WHERE id = $id";

    if (mysqli_query($db, $sql)) {
        echo "<p>Entry deleted.</p>";
        echo "<p><a href=\"gb-admin.php\">Back to overview</a></p>";
    } else {
        echo "Error: " . mysqli_error($db);
    }
}

mysqli_close($db);
?>