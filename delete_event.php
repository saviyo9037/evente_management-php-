<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "Event deleted successfully.";
    } else {
        echo "Error deleting event.";
    }
    $stmt->close();
} else {
    echo "No ID provided.";
}

?>
<br><a href="index.php">View Events</a>
