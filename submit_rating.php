<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'mrembo_saloon';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;

// Define status based on rating
switch ($rating) {
    case 1:
        $status = 'VERY POOR';
        break;
    case 2:
        $status = 'POOR';
        break;
    case 3:
        $status = 'AVERAGE';
        break;
    case 4:
        $status = 'GOOD';
        break;
    case 5:
        $status = 'EXCELLENT';
        break;
    default:
        $status = null;
}

if ($status) {
    $sql = "INSERT INTO ratings (rating, status) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $rating, $status);
    $stmt->execute();
    $stmt->close();
    echo "Success: $status";
} else {
    echo "Invalid rating";
}

$conn->close();
?>