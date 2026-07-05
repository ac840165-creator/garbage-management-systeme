<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

// Fetch all complaints
$sql = "SELECT * FROM complaints ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: green;
            color: white;
        }
        .btn-solve {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        .btn-solve:hover {
            background-color: #218838;
        }
        .status-pending { color: red; font-weight: bold; }
        .status-solved { color: green; font-weight: bold; }
    </style>
</head>
<body>

<header>
    <h1>Admin Panel - Manage Complaints</h1>
</header>

<nav>
    <a href="index.html">Home</a>
</nav>

<section>
    <h2>All Complaints</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Location</th>
            <th>Description</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $statusClass = ($row['status'] == 'Pending') ? 'status-pending' : 'status-solved';
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['user_id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['location']) . "</td>";
                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                echo "<td>" . $row['created_at'] . "</td>";
                echo "<td class='$statusClass'>" . $row['status'] . "</td>";
                echo "<td>";
                if ($row['status'] == 'Pending') {
                    echo "<form action='update_status.php' method='POST' style='margin:0;'>
                            <input type='hidden' name='complaint_id' value='" . $row['id'] . "'>
                            <button type='submit' class='btn-solve'>Mark as Solved</button>
                          </form>";
                } else {
                    echo "Solved";
                }
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' style='text-align:center;'>No complaints found</td></tr>";
        }
        ?>
    </table>
</section>

</body>
</html>
