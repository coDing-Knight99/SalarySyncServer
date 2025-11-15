<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");


include 'db.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $department=$_POST['department'];
    $position=$_POST['position'];
    $salary=$_POST['salary'];
    $overtimerate=$_POST['overtimerate'];
    $joiningdate=$_POST['joiningdate'];
    $status=$_POST['status'];

    $sql="INSERT INTO employee (name, email, dept, salary, position, overtimerate, joiningdate, status) VALUES ('$name','$email','$department','$salary','$position','$overtimerate','$joiningdate','$status')";
    if(mysqli_query($conn,$sql)){
        echo "New employee added successfully";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

?>