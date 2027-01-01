<?php
// Step 1 of the six steps: establish a connection
$conn = new mysqli("localhost", "root", "", "shop_api");

if ($conn->connect_error) {
    die(json_encode(["status" => false, "message" => "Connection failed"]));
}
