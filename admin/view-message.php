<?php
session_start();
include('../config.php');
if(!isset($_SESSION['admin'])) header("Location: index.php");

$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
?>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Subject</th>
    <th>Message</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['subject']; ?></td>
    <td><?= $row['message']; ?></td>
</tr>
<?php } ?>
</table>
