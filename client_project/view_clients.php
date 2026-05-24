<?php
include 'config.php';

$result = $conn->query("SELECT * FROM clients");
?>

<h2>Clients</h2>

<input type="text" id="search" placeholder="Search clients..." style="padding:10px;width:250px;">

<br><br>

<?php while($row = $result->fetch_assoc()) { ?>

<div style="background:white;padding:15px;border-radius:10px;margin-bottom:10px;box-shadow:0 2px 5px rgba(0,0,0,0.1);">

    <strong><?php echo $row['name']; ?></strong><br>

    📧 <?php echo $row['email']; ?><br>
    📞 <?php echo $row['phone']; ?><br>

    <!-- STATUS -->
    <span style="padding:5px 10px;border-radius:8px;
        background:
        <?php echo $row['status']=='active' ? 'green' : ($row['status']=='inactive' ? 'gray' : 'orange'); ?>;
        color:white;">
        <?php echo $row['status']; ?>
    </span>

    <br><br>

    <a href="edit_client.php?id=<?php echo $row['client_id']; ?>">Edit</a> |
    <a href="delete_client.php?id=<?php echo $row['client_id']; ?>">Delete</a>

</div>

<?php } ?>

<!-- ✅ SINGLE BUTTON (OUTSIDE LOOP) -->
<div style="text-align:center; margin:40px 0;">
    <a href="dashboard.php" class="dashboard-btn">
        ⬅ Back to Dashboard
    </a>
</div>

<style>
.dashboard-btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 12px 25px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
    transition: 0.3s;
}

.dashboard-btn:hover {
    background: linear-gradient(135deg, #5a67d8, #6b46c1);
}
</style>