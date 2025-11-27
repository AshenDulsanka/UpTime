<?php

/*
Rui Santos
Complete project details at https://RandomNerdTutorials.com/esp32-esp8266-mysql-database-php/
Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files.
The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.
*/

$servername = "localhost";

// REPLACE with your Database name
$dbname = "YOUR_DATABASE_NAME";

// REPLACE with Database user
$username = "YOUR_DATABASE_USERNAME";

// REPLACE with Database user password
$password = "YOUR_DATABASE_PASSWORD";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT oilPressure FROM sensordata WHERE timeofdata >= DATE_SUB(NOW(), INTERVAL 1 HOUR) ORDER BY timeofdata DESC";
$data = array();

if ($result = $conn->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $oilPressure = $row["oilPressure"];
        $data[] = $oilPressure;
    }
    $result->free();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

echo json_encode($data);
$conn->close();
?>