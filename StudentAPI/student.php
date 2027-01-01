<?php 
require "config.php";

// CREATE FUNCTION CELAN
function clean($con, $field){
    return trim($_POST[$field] ?? '');
}


// function is used reading input
function CreateStd($con){
    $fullname = clean($con, "fullname");
    $password = clean($con, "password");

    if($fullname == "" || $password == ""){sg 
        {
            return[
                "status" => false,
                "message" => 'fullname and password is required'
            ];
        }
    }
    // check whether the student already exist
    $check = $con -> query("SELECT id FROM  students where fullname = '$fullname'");
    // How to check if student exist
    if($check -> num_rows > 0) {
        return[
            "status" => false,
            "message" => "Student already exist"
        ];
    }
    // insert student information
    $sql = "INSERT INTO students(fullname, password)
    VALUES ('$fullname', Password('$password'))";
    //execute your insert query
    if ($con->query($sql)){
        return[
            "status" => true,
            "message" => "Student registered successfully",
            "data" =>
            [
                "id" => $con->insert_id
            ]
        ];
    }
}


//insert student information
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $response = CreateStd($con);
    echo json_encode($response, JSON_PRETTY_PRINT);
}
?>