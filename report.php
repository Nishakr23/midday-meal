<?php
include 'db.php';
?>

<h1>Food Stock Report</h1>

<!-- ===================== 1. ADDED STOCK ===================== -->
<h2>1. Added Stock</h2>

<table border="1" cellpadding="10">
<tr>
<th>Date</th>
<th>Item</th>
<th>School</th>
<th>Quantity Added</th>
</tr>

<?php
$added = mysqli_query($conn, "
SELECT stock.*, schools.school_name 
FROM stock
LEFT JOIN schools ON schools.id = stock.school_id
ORDER BY added_date DESC
");

while($row = mysqli_fetch_assoc($added)){
?>
<tr>
<td><?= $row['added_date'] ?></td>
<td><?= $row['item_name'] ?></td>
<td><?= $row['school_name'] ?></td>
<td><?= $row['quantity'] ?></td>
</tr>
<?php } ?>
</table>

<br><br>

<!-- ===================== 2. DAILY USAGE ===================== -->
<h2>2. Daily Food Usage</h2>

<table border="1" cellpadding="10">
<tr>
<th>Date</th>
<th>Item</th>
<th>School</th>
<th>Used Quantity</th>
</tr>

<?php

$usage = mysqli_query($conn, "
SELECT usage_stock.*, schools.school_name 
FROM usage_stock
LEFT JOIN schools ON schools.id = usage_stock.school_id
ORDER BY used_date DESC
");

while($row = mysqli_fetch_assoc($usage)){
?>
<tr>
<td><?= $row['used_date'] ?></td>
<td><?= $row['item_name'] ?></td>
<td><?= $row['school_name'] ?></td>
<td><?= $row['quantity_used'] ?></td>
</tr>
<?php } ?>
</table>

<br><br>

<!-- ===================== 3. REMAINING STOCK ===================== -->
<h2>3. Remaining Stock + Status</h2>

<table border="1" cellpadding="10">
<tr>
<th>Item</th>
<th>School</th>
<th>Total Added</th>
<th>Total Used</th>
<th>Remaining</th>
<th>Status</th>
</tr>

<?php
$remaining_query = mysqli_query($conn, "
SELECT 
    s.item_name,
    s.school_id,
    schools.school_name,

    SUM(s.quantity) as total_added,

    COALESCE(SUM(u.quantity_used), 0) as total_used

FROM stock s

LEFT JOIN usage_stock u 
    ON u.item_name = s.item_name 
    AND u.school_id = s.school_id

LEFT JOIN schools 
    ON schools.id = s.school_id

GROUP BY s.item_name, s.school_id
");

while($row = mysqli_fetch_assoc($remaining_query)){

    $remaining = $row['total_added'] - $row['total_used'];

    // STATUS LOGIC
    if($remaining <= 10){
        $status = "<span style='color:red;'>⚠ Alert</span>";
    }
    elseif($remaining <= 30){
        $status = "<span style='color:orange;'>⚡ Medium</span>";
    }
    else{
        $status = "<span style='color:green;'>✅ Good</span>";
    }
?>
<tr>
<td><?= $row['item_name'] ?></td>
<td><?= $row['school_name'] ?></td>
<td><?= $row['total_added'] ?></td>
<td><?= $row['total_used'] ?></td>
<td><?= $remaining ?></td>
<td><?= $status ?></td>
</tr>

<?php } ?>

</table>