<?php

include "db.php";

$title = $_POST['title'];
$description = $_POST['description'];
$event_date = $_POST['event_date'];
$location = $_POST['location'];

$sql = "INSERT INTO events(title,description,event_date,location)
VALUES('$title','$description','$event_date','$location')";

if(mysqli_query($conn,$sql)){
    echo "Event Added Successfully";
}else{
    echo "Error";
}

?>
<br>
<a href="index.php">View Events</a>