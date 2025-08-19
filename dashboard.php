<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include "db.php";

// Get logged-in user role
$user = $_SESSION['username'];
$sql = "SELECT role FROM users WHERE username='$user'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$role = $row['role'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Air Quality Dashboard</title>
    <link rel="stylesheet" href="styles.css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Dashboard</h2>
    <ul>
        <li><a href="dashboard.php">📊 Real-Time Air Quality</a></li>
        <?php if ($role == 'admin') { ?>
            <li><a href="dashboard.php?view=admins">👤 Manage Admins</a></li>
        <?php } ?>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</div>

<!-- Content -->
<div class="content">
    <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>

    <?php
    // If admin clicks Manage Admins
    if (isset($_GET['view']) && $_GET['view'] == 'admins' && $role == 'admin') {
        include "admins.php"; // ✅ Admin CRUD page
    } else {
    ?>
    <!-- Air Quality Dashboard -->
    <div class="container">
        <h1>🌍 Real-Time Air Quality Dashboard</h1>
        <p id="location">📍 Location: Loading...</p>

        <!-- AQI Status -->
        <div class="card" id="aqi-card">
            <h2>Air Quality Index (AQI)</h2>
            <h3 id="aqi">--</h3>
            <p id="aqi-status">Loading...</p>
        </div>

        <!-- Sensor Readings -->
        <div class="grid">
            <div class="card"><h3>CO</h3><p id="co">--</p></div>
            <div class="card"><h3>CO₂</h3><p id="co2">--</p></div>
            <div class="card"><h3>PM2.5</h3><p id="pm25">--</p></div>
            <div class="card"><h3>PM10</h3><p id="pm10">--</p></div>
            <div class="card"><h3>NO₂</h3><p id="no2">--</p></div>
            <div class="card"><h3>O₃</h3><p id="o3">--</p></div>
            <div class="card"><h3>Temperature</h3><p id="temp">-- °C</p></div>
            <div class="card"><h3>Humidity</h3><p id="hum">-- %</p></div>
        </div>

        <!-- Graph -->
        <div class="card">
            <h2>Pollutant Trends</h2>
            <canvas id="pollutantChart"></canvas>
        </div>

        <!-- Alerts -->
        <div class="card" id="alert-box">
            <h2>⚠ Alerts & Notifications</h2>
            <p id="alerts">No alerts</p>
        </div>

        <!-- Reports -->
        <div class="card">
            <h2>📑 Data Logs</h2>
            <a href="export.php" class="btn">Download CSV Report</a>
        </div>
    </div>
    <?php } ?>
</div>

<script>
// Fetch sensor data every 5 seconds
async function fetchData() {
    const res = await fetch("fetch_data.php");
    const data = await res.json();

    if (data) {
        document.getElementById("location").innerText = "📍 Location: " + data.location;
        document.getElementById("aqi").innerText = data.aqi;
        document.getElementById("co").innerText = data.co + " ppm";
        document.getElementById("co2").innerText = data.co2 + " ppm";
        document.getElementById("pm25").innerText = data.pm25 + " µg/m³";
        document.getElementById("pm10").innerText = data.pm10 + " µg/m³";
        document.getElementById("no2").innerText = data.no2 + " ppb";
        document.getElementById("o3").innerText = data.o3 + " ppb";
        document.getElementById("temp").innerText = data.temperature + " °C";
        document.getElementById("hum").innerText = data.humidity + " %";

        // AQI Status
        let status = "Good";
        if (data.aqi > 50 && data.aqi <= 100) status = "Moderate";
        else if (data.aqi > 100 && data.aqi <= 200) status = "Unhealthy";
        else if (data.aqi > 200) status = "Hazardous";

        document.getElementById("aqi-status").innerText = status;

        // Alerts
        let alerts = [];
        if (data.pm25 > 100) alerts.push("High PM2.5 level detected!");
        if (data.pm10 > 150) alerts.push("High PM10 level detected!");
        if (data.co > 10) alerts.push("High CO level detected!");
        if (alerts.length > 0) {
            document.getElementById("alerts").innerText = alerts.join(" | ");
            document.getElementById("alert-box").style.background = "#ffcccc";
        } else {
            document.getElementById("alerts").innerText = "No alerts";
            document.getElementById("alert-box").style.background = "#fff";
        }

        // Update chart
        pollutantChart.data.labels.push(new Date().toLocaleTimeString());
        pollutantChart.data.datasets[0].data.push(data.pm25);
        pollutantChart.data.datasets[1].data.push(data.pm10);
        if (pollutantChart.data.labels.length > 10) {
            pollutantChart.data.labels.shift();
            pollutantChart.data.datasets.forEach(ds => ds.data.shift());
        }
        pollutantChart.update();
    }
}

// Chart.js
const ctx = document.getElementById('pollutantChart').getContext('2d');
const pollutantChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [],
        datasets: [
            { label: "PM2.5", borderColor: "red", data: [], fill: false },
            { label: "PM10", borderColor: "blue", data: [], fill: false }
        ]
    },
    options: { responsive: true }
});

setInterval(fetchData, 5000);
fetchData();
</script>

</body>
</html>
