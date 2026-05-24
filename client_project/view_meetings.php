<?php
include 'config.php';
$result = $conn->query("SELECT * FROM meetings ORDER BY meeting_date ASC, meeting_time ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Meetings</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 950px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        /* Status Badge */
        .badge {
            padding: 5px 10px;
            border-radius: 8px;
            color: white;
            font-size: 12px;
        }

        .today {
            background: green;
        }

        .upcoming {
            background: orange;
        }

        .past {
            background: gray;
        }

        /* Delete Button */
        .delete-btn {
            background: red;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .delete-btn:hover {
            background: darkred;
        }

        /* Dashboard Button */
        .dashboard-btn {
            display: inline-block;
            margin-top: 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .dashboard-btn:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>

<h2>📅 Meetings</h2>

<div class="table-container">

<table>
<tr>
    <th>Client</th>
    <th>Date</th>
    <th>Time</th>
    <th>Purpose</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php 
date_default_timezone_set("Asia/Kolkata");

while($row = $result->fetch_assoc()) {

    $currentDateTime = date("Y-m-d H:i:s");
    $meetingDateTime = $row['meeting_date'] . " " . $row['meeting_time'];

    if(date("Y-m-d") == $row['meeting_date']) {
        $status = "<span class='badge today'>Today</span>";
    } elseif($meetingDateTime > $currentDateTime) {
        $status = "<span class='badge upcoming'>Upcoming</span>";
    } else {
        $status = "<span class='badge past'>Past</span>";
    }
?>

<tr>
    <td><?php echo $row['client_name']; ?></td>
    <td><?php echo $row['meeting_date']; ?></td>
    <td><?php echo $row['meeting_time']; ?></td>
    <td><?php echo $row['purpose']; ?></td>
    <td><?php echo $status; ?></td>

    <!-- DELETE BUTTON -->
    <td>
        <a href="delete_meeting.php?id=<?php echo $row['meeting_id']; ?>" 
           onclick="return confirm('Are you sure you want to delete this meeting?');"
           class="delete-btn">
           🗑 Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

<!-- Dashboard Button -->
<div class="center">
    <a href="dashboard.php" class="dashboard-btn">
        ⬅ Back to Dashboard
    </a>
</div>

</body>
</html>