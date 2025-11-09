<?php
$rows = file_exists("users.csv") ? array_map('str_getcsv', file("users.csv")) : [];
$fields = ["Full Name","Email","Phone","DOB","Gender","Course","Country","State","City","Pincode","Address","Date Submitted"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Registered Users</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>All Registered Users</h2>
    <table>
        <tr>
            <?php foreach($fields as $f) echo "<th>$f</th>"; ?>
        </tr>
        <?php foreach($rows as $row){
            echo "<tr>";
            foreach($row as $cell) echo "<td>$cell</td>";
            echo "</tr>";
        } ?>
    </table>
    <a href="index.php"><button>Back to Registration</button></a>
</div>
</body>
</html>
