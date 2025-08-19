<?php
include "db.php";

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="air_quality_logs.csv"');

$output = fopen("php://output", "w");
fputcsv($output, ["ID", "Location", "CO", "CO2", "PM2.5", "PM10", "NO2", "O3", "Temperature", "Humidity", "AQI", "Timestamp"]);

$sql = "SELECT * FROM sensor_data ORDER BY timestamp DESC";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}

fclose($output);
?>
