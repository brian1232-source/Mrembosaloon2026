<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'mrembo_saloon';

// Connect to database
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone'];
$service = $_POST['service'];
$date    = $_POST['date'];
$time    = $_POST['time'];
$message = $_POST['message'];

// Prepare SQL statement
$sql = "INSERT INTO appointments (name, email, phone, service, appointment_date, appointment_time, message) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

// Bind and execute
$stmt->bind_param("sssssss", $name, $email, $phone, $service, $date, $time, $message);

if ($stmt->execute()) {
    // Show confirmation message
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Appointment Booked</title>
        <link href='https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap' rel='stylesheet'>
        <style>
            body {
                font-family: 'Open Sans', sans-serif;
                background-color: #fdf8f5;
                text-align: center;
                padding: 50px;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 80vh;
            }
            .box {
                background-color: #fff;
                border-top: 5px solid #e07a5f;
                padding: 40px;
                border-radius: 10px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                max-width: 500px;
            }
            h2 {
                font-family: 'Playfair Display', serif;
                font-size: 2em;
                color: #2c3e50;
                margin-bottom: 20px;
            }
            p { color: #555; margin-bottom: 30px; }
            .btn {
                background-color: #e07a5f;
                color: white;
                padding: 12px 25px;
                text-decoration: none;
                border-radius: 5px;
                font-weight: bold;
            }
            .btn:hover { background-color: #c45d42; }
        </style>
    </head>
    <body>
        <div class='box'>
            <h2>✅ Appointment Booked!</h2>
            <p>Thank you, <strong>" . htmlspecialchars($name) . "</strong>. Your appointment for <strong>" . htmlspecialchars($service) . "</strong> on <strong>" . htmlspecialchars($date) . "</strong> at <strong>" . htmlspecialchars($time) . "</strong> has been received.</p>
            <a href='index.html' class='btn'>Return to Home</a>
        </div>
    </body>
    </html>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>