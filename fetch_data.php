<?php
include "db.php";

$sql = "SELECT * FROM sensor_data ORDER BY timestamp DESC LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row);
} else {
    echo json_encode(null);
}
?>
