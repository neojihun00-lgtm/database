<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST ['name'];
    $email = $_POST ['email'];
    $password = $_POST ['password'];
}

$sql = "INSERT INTO user_table (username, email, password)
VALUES ('$name', '$email', '$password')";
 if ($conn->query($sql)===TRUE) {
    echo "New record created successfully";
 } else {
    echo "Error: " . $conn->error;
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST"> 
        name: <input type="text" name="name" required>
         <br>
        email: <input type="text" name="email" required>
         <br>
        password: <input type="passwod" name="password" required>
         <br>
        <button type ="submit"> Insert</button>
    </form>

        

</body>
</html>