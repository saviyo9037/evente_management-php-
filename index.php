<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Events</title>
</head>

<body>

<h2>Event List</h2>

<a href="create_event.php">Add New Event</a>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Date</th>
<th>Location</th>
<th>Actions</th>
</tr>

<?php

$sql = "SELECT * FROM events";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

echo "<tr>
<td>".$row['id']."</td>
<td>".$row['title']."</td>
<td>".$row['description']."</td>
<td>".$row['event_date']."</td>
<td>".$row['location']."</td>
<td>
<a href='edit_event.php?id=".$row['id']."'>Edit</a> | 
<a href='delete_event.php?id=".$row['id']."' onclick='return confirm(\"Are you sure?\")'>Delete</a>
</td>
</tr>";

}

?>

</table>

</body>
</html>