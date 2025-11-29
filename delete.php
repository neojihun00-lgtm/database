<?php
include 'db.php' ;
$id = $_GET['id'];

$sql = "Delete From user_table WHERE id=$id";
 
if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully";
}else {
    echo "Error deleting record: " . $conn->error;
}
?>