<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    
    $sql = "INSERT INTO attendance (name, email, date, time) VALUES ('$name', '$email', '$date', '$time')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Attendance recorded!'); window.location.href='index.html';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>