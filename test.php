<?php
session_start();
echo "Session status: " . session_status() . "<br>";
echo "Session ID: " . session_id() . "<br>";

if(isset($_SESSION['admin_id'])) {
    echo "Logged in as: " . $_SESSION['admin_name'] . "<br>";
    echo '<a href="dashboard.php">Go to Dashboard</a>';
} else {
    echo "Not logged in. <a href='index.php'>Login</a>";
}
?>