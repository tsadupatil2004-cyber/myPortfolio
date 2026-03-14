<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body style="padding: 50px;">
    <h2>Inbound Inquiries</h2>
    <table border="1" style="width:100%; border-collapse: collapse; margin-top: 20px;">
        <tr style="background:#eee;"><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM contacts");
        while($row = mysqli_fetch_assoc($res)) {
            echo "<tr><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['message']}</td><td>{$row['submitted_at']}</td></tr>";
        }
        ?>
    </table>
    <br><a href="index.php">Return to Site</a>
</body>
</html>