<?php
session_start();
include 'db.php';

// If user is not logged in, redirect them to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch the complaints submitted by this user
$sql = "SELECT id, location, created_at FROM complaints WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Status - EcoManage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header style="position: relative;">
        <button onclick="history.back()" class="btn-back">
            &larr; Back
        </button>
        <h1>EcoManage</h1>
    </header>

    <nav>
        <a href="dashboard.html">Dashboard</a>
        <a href="complaint.html">Report Issue</a>
    </nav>

    <main class="main-content">
        <div class="card" style="max-width: 500px;">
            <div class="card-header">
                <h2>Check Status</h2>
                <p>View the progress of your submitted reports</p>
            </div>
            <form action="get_status.php" method="post">
                <div class="form-group">
                    <label class="form-label" for="complaint_id">Select Complaint</label>
                    <select id="complaint_id" name="complaint_id" required>
                        <option value="" disabled selected>-- Select a Complaint --</option>
                        <?php
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                // Show the ID, Location, and Time of the complaint
                                echo "<option value='" . $row['id'] . "'>ID: " . $row['id'] . " - " . htmlspecialchars($row['location']) . " (" . $row['created_at'] . ")</option>";
                            }
                        } else {
                            echo "<option value='' disabled>No complaints found</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="margin-top: 1rem;">View Details</button>
            </form>
        </div>
    </main>

</body>
</html>
