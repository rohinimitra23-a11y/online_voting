<?php
include "db.php";
$candidates = mysqli_query($conn, "SELECT * FROM candidates");
?>

<html>
<body>
<h2>Vote Here</h2>
<form action="result.php" method="POST">
<select name="candidate">
<?php while($row = mysqli_fetch_assoc($candidates)){ ?>
<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
<?php } ?>
</select>
<button type="submit">Vote</button>
</form>
</body>
</html>
