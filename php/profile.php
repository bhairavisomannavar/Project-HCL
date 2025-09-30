<?php
require 'vendor/autoload.php';
$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->test->profiles;

if($_POST['action']=="load"){
    $email=$_POST['email'];
    $profile=$collection->findOne(['email'=>$email]);
    if($profile){
        echo json_encode(["status"=>"success","data"=>$profile]);
    }else{
        
            echo json_encode([
                "status" => "success",
                "data" => [
                "username" => "",
                    "age" => "",
                "dob" => "",
                "contact" => ""
    ]
]);


    }
}

if($_POST['action']=="update"){
    $email=$_POST['email'];
    $data=[
        "username"=>$_POST['username'],
        "age"=>$_POST['age'],
        "dob"=>$_POST['dob'],
        "contact"=>$_POST['contact'],
        "email"=>$email
    ];
    $collection->updateOne(["email"=>$email], ['$set'=>$data], ["upsert"=>true]);
    echo json_encode(["status"=>"success","message"=>"Profile Updated Successfully!"]);
}
?>