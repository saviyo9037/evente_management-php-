<!DOCTYPE html>
<html>
<head>
<title>Create Event</title>
</head>

<body>

<h2>Create Event</h2>

<form action="insert_event.php" method="POST">

Title<br>
<input type="text" name="title" required><br><br>

Description<br>
<textarea name="description"></textarea><br><br>

Event Date<br>
<input type="date" name="event_date"><br><br>

Location<br>
<input type="text" name="location"><br><br>

<button type="submit">Add Event</button>

</form>

<a href="index.php">View Events</a>

</body>
</html>