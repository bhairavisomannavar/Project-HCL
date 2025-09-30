<?php
$host="localhost"; $db="test"; $user="root"; $pass="";
$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error){ die(json_encode(["status"=>"error","message"=>"DB Error"])); }

$email=$_POST['email']; $password=$_POST['password'];
$stmt=$conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s",$email); $stmt->execute();
$result=$stmt->get_result();

if($result->num_rows>0){
    $user=$result->fetch_assoc();
    if(password_verify($password,$user['password'])){
        echo json_encode(["status"=>"success","email"=>$user['email']]);
    }else{
        echo json_encode(["status"=>"error","message"=>"Invalid Password"]);
    }
}else{
    echo json_encode(["status"=>"error","message"=>"User Not Found"]);
}
$stmt->close(); $conn->close();
?>