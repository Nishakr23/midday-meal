
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #2c3e50;
    height: 100vh;
    color: white;
    padding-top: 20px;
}

.sidebar h2 {
    text-align: center;
}

.sidebar a {
    display: block;
    color: white;
    padding: 15px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #1abc9c;
}

/* Main Content */
.main {
    flex: 1;
    padding: 20px;
    background: #ecf0f1;
}

.card {
    background: white;
    padding: 20px;
    margin: 10px;
    display: inline-block;
    width: 200px;
    text-align: center;
    border-radius: 10px;
}

</style>
</head>

<body>

<div class="sidebar">
    <h2>School</h2>
    <a href="schooldashboard.php">Dashboard</a>
    <a href="add_student.php">Add Students</a>
    <a href="a_school_complain.php">Complaints</a>
    <a href="attendance.php">Reports</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>School Dashboard</h1>

    <a href="attendance_report.php"><div class="card">Total Students<br><h2>120</h2></div></a>
    <a href="s_feedback_view.php"><div class="card">Complaints<br><h2>15</h2></div></a>
    <a href="view_food.php"><div class="card">Meals Served<br><h2>300</h2></div>
</div>

</body>
</html>