<?php
include 'config.php';

$id = $_GET['id'];

$conn->query("DELETE FROM meetings WHERE meeting_id=$id");

header("Location: view_meetings.php");
exit();
?>