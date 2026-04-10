<?php
include 'db.php';

$query = "SELECT students.name, students.course, attendance.date, attendance.status
          FROM attendance
          JOIN students ON students.id = attendance.student_id
          ORDER BY attendance.date DESC";

$result = mysqli_query($conn, $query);


// Count present & absent
$countQuery = "SELECT 
COUNT(CASE WHEN status='Present' THEN 1 END) AS present
FROM attendance";

$countResult = mysqli_query($conn, $countQuery);
$countData = mysqli_fetch_assoc($countResult);
?>

<h2>Attendance Report</h2>
<h3>
Total: <?php echo $countData['present']; ?>
</h3>

<table border="1">
<tr>
<th>Name</th>
<th>Course</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>
</table>