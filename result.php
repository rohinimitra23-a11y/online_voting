<?php
include "db.php";

$id = $_POST['candidate'];
mysqli_query($conn, "UPDATE candidates SET votes = votes + 1 WHERE id=$id");

$results = mysqli_query($conn, "SELECT * FROM candidates");
?>
<html>
<body>
<h2>Voting Results</h2>
<table border="1" cellpadding="8">
<tr><th>Candidate</th><th>Votes</th></tr>
<?php while($row = mysqli_fetch_assoc($results)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['votes']; ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
