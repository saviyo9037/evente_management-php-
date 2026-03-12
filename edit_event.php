<!DOCTYPE html>
<html>
<head>
<title>Edit Event</title>
</head>
<body>

<h2>Edit Event</h2>

<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
?>

<form action="update_event.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

Title<br>
<input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required><br><br>

Description<br>
<textarea name="description"><?php echo htmlspecialchars($row['description']); ?></textarea><br><br>

Event Date<br>
<input type="date" name="event_date" value="<?php echo $row['event_date']; ?>"><br><br>

Location<br>
<input type="text" name="location" value="<?php echo htmlspecialchars($row['location']); ?>"><br><br>

<button type="submit">Update Event</button>
</form>

<?php
    } else {
        echo "Event not found.";
    }
    $stmt->close();
} else {
    echo "No ID provided.";
}
?>

<a href="index.php">View Events</a>

</body>
</html>
