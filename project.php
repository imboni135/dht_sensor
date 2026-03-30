<?php
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iot_project";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed"]));
}

// Get the POST sensitive data
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['temperature']) && isset($data['humidity'])) {
    $temp = $data['temperature'];
    $hum = $data['humidity'];

    $sql = "INSERT INTO sensor_data (temperature, humidity) VALUES ($temp, $hum)";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Input"]);
}

$conn->close();
?>