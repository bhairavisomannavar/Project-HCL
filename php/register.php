<?php
$host="localhost"; $db="test"; $user="root"; $pass="";
$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error){ die("Connection failed"); }

$username=$_POST['username'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$stmt=$conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss",$username,$email,$password);

if($stmt->execute()){
    echo '<div class="alert alert-success">Registration Successful!</div>';
}else{
    echo '<div class="alert alert-danger">Email Already Exists!</div>';
}
$stmt->close(); $conn->close();
?>