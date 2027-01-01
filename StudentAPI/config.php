<?php 
$con = new mysqli("localhost", "root", "", "schoolapi");

if($con -> connect_error){
    die(json_encode(
        [
            "status" => false,
            "message" => "connection fail"
        ]
    ));
} 

?>