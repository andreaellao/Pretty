<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Mark Attendance</title>
</head>
<body>

<h2>Mark Attendance</h2>

<form method="post" action="">
  Name: <input type="text" name="student_name" required><br><br>
  Status:
  <select name="status" required>
    <option value="Present">Present</option>
    <option value="Absent">Absent</option>
  </select><br><br>
  <input type="submit" name="submit" value="Save">
</form>

<?php
if (isset($_POST['submit'])) {
  $student_name = $_POST['student_name'];
  $status = $_POST['status'];
  $date = date("Y-m-d");

  $sql = "INSERT INTO attendance (student_name, date, status)
          VALUES ('$student_name', '$date', '$status')";

  if (mysqli_query($conn, $sql)) {
    echo "Attendance saved successfully!<br>";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>

<br>
<a href="view_attendance.php">View Attendance</a>

</body>
</html>
