<?php
include 'db.php'; 

$sql = "SELECT * FROM user_table";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' cellspacing='0'>
    <tr>
        <th>ID</th>
        <th>NAME</th>
        <th>EMAIL</th>
        <th>Action</th>
    </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['username']."</td>
            <td>".$row['email']."</td>
            <a href='delete.php?id=".$row['id']."'>Delete</a>
            
        </tr>";
    }

    echo "</table>";
} else {
    echo "No records found!";
}
?>
