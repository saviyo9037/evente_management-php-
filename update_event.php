<?php
include "db.php";

if ($_POST) {
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    
    $stmt = $conn->prepare("UPDATE events SET title = ?, description = ?, event_date = ?, location = ? WHERE id = ?");
    $stmt->bind_param("sss si", $title, $description, $event_date, $location, $id);
    
    if ($stmt->execute()) {
        echo "Event updated successfully.";
    } else {
        echo "Error updating event.";
    }
    $stmt->close();
}
?>
<br><a href="index.php">View Events</a>
