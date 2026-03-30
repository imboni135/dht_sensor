<?php
// 1. Gushyiraho ubwoko bwa data (JSON) kugira ngo JavaScript ibyumve
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

// 2. Guhuza na Database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

// 3. SELECT: Guhura n'ibyo uherutse kwinjiza (Latest Data)
// Iri tegeko rishaka umurongo uheruka (ID nini kurusha izindi)
$latest_sql = "SELECT temperature, humidity, reading_time FROM sensor_data ORDER BY id DESC LIMIT 1";
$latest_result = $conn->query($latest_sql);
$latest = $latest_result->fetch_assoc();

// 4. SELECT: Guhura n'imbonerahamwe (History Table)
// Iri rishaka imirongo 10 yaherutse
$history_sql = "SELECT temperature, humidity, reading_time FROM sensor_data ORDER BY id DESC LIMIT 10";
$history_result = $conn->query($history_sql);
$history = [];
while($row = $history_result->fetch_assoc()) {
    $history[] = $row;
}

// 5. Kohereza data kuri Dashboard
echo json_encode([
    "latest" => $latest,
    "history" => $history
]);

$conn->close();
?>