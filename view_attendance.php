<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Attendance</title>
</head>
<body>

<h2>Attendance Records</h2>

<table border="1" cellpadding="5">
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Date</th>
  <th>Status</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM attendance ORDER BY id DESC");

if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['student_name']}</td>
            <td>{$row['date']}</td>
            <td>{$row['status']}</td>
          </tr>";
  }
} else {
  echo "<tr><td colspan='4'>No records found</td></tr>";
}
?>

</table>

<br>
<a href="mark_attendance.php">Back</a>

</body>
</html>
