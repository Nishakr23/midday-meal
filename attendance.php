<?php
include 'db.php';

$date = date("Y-m-d");
$students = mysqli_query($conn, "SELECT * FROM students");

if(isset($_POST['save'])){

    foreach($_POST['status'] as $id => $status){

        $query = "INSERT INTO attendance(student_id, date, status)
                  VALUES('$id','$date','$status')
                  ON DUPLICATE KEY UPDATE status='$status'";

        mysqli_query($conn, $query);
    }

    echo "<h3 style='color:green;'>Attendance Saved!</h3>";
}
?>

<h2>Mark Attendance (<?php echo $date; ?>)</h2>

<form method="POST">
<table border="1" cellpadding="10">
<tr>
<th>Name</th>
<th>Course</th>
<th>Present</th>
</tr>

<?php while($row = mysqli_fetch_assoc($students)) { ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['course']; ?></td>

<td>
    <!-- Hidden field (default Absent) -->
    <input type="hidden" name="status[<?php echo $row['id']; ?>]" id="status_<?php echo $row['id']; ?>" value="Absent">

    <!-- Present Button -->
    <button type="button" onclick="markPresent(<?php echo $row['id']; ?>, this)">
        Present
    </button>
</td>

</tr>
<?php } ?>

</table>

<br>
<button name="save">Save Attendance</button>
</form>

<script>
function markPresent(id, btn){

    let input = document.getElementById("status_" + id);

    if(input.value === "Absent"){
        input.value = "Present";
        btn.classList.add("active");
    } else {
        input.value = "Absent";
        btn.classList.remove("active");
    }
}
</script>

<style>
button {
    padding: 5px 10px;
    cursor: pointer;
}

.active {
    background-color: green;
    color: white;
}
</style>