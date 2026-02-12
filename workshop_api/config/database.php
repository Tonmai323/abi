<?php
$host = "localhost";
$username = "it67040233125";
$password = "B2X7M8F6";
$db = "it67040233125";

$conn = new mysqli($host, $username, $password, $db);
if ($conn->connect_error) {
    die(json_encode([
        "status" => 500,
        "message" => "Database connection failed"
    ]));
}
