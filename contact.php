<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // default password for XAMPP
$dbname = 'mrembo_saloon'; // your actual database name

// Connect to database
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name    = trim($_POST['name']);
$email   = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$phone   = trim($_POST['phone']);
$message = trim($_POST['message']);

// Prepare SQL statement
$sql = "INSERT INTO contact (name, email, phone, message) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

// Bind and execute
$stmt->bind_param("ssss", $name, $email, $phone, $message);

if ($stmt->execute()) {
    // Send the customer's message to the salon's email
    $salon_email = "brianndanu31@gmail.com"; // **REPLACE WITH YOUR SALON'S EMAIL**
    $salon_subject = "New Contact Form Message from " . $name;
    $salon_message_body = "You have received a new message from your website contact form.\n\n" .
                          "Name: " . $name . "\n" .
                          "Email: " . $email . "\n" .
                          "Phone: " . $phone . "\n\n" .
                          "Message:\n" . $message;
    $salon_headers = "From: no-reply@mrembosaloon.com" . "\r\n" . "Reply-To: " . $email;
    mail($salon_email, $salon_subject, $salon_message_body, $salon_headers);

    // Send auto-reply email to the customer
    $auto_reply_subject = "Thanks for contacting Mrembo Saloon";
    $auto_reply_message = "Dear " . $name . ",\n\nThanks for contacting Mrembo Saloon. We are working on it and we will get in touch with you soon.\n\nBest regards,\nMrembo Saloon Team";
    $auto_reply_headers = "From: no-reply@mrembosaloon.com"; // You can use a no-reply address

    // Use mail() function to send email. Note: Your server must be configured to send emails.
    mail($email, $auto_reply_subject, $auto_reply_message, $auto_reply_headers);

    // Show confirmation message on the website
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Message Sent</title>
        <link href='https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap' rel='stylesheet'>
        <style>
            body {
                font-family: 'Open Sans', sans-serif;
                background-color: #fdf8f5;
                text-align: center;
                padding: 50px;
            }
            .box {
                background-color: #e07a5f;
                color: white;
                padding: 40px;
                border-radius: 10px;
                display: inline-block;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                max-width: 500px;
            }
            h2 {
                font-family: 'Playfair Display', serif;
                font-size: 2em;
                margin-bottom: 20px;
            }
            .buttons {
                margin-top: 30px;
            }
            button {
                margin: 10px;
                padding: 12px 25px;
                font-size: 16px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                transition: background-color 0.3s;
            }
            .go-back {
                background-color: #3d5a80;
                color: white;
            }
            .exit {
                background-color: #98c1d9;
                color: #293241;
            }
        </style>
    </head>
    <body>
        <div class='box'>
            <h2>✅ Thank You!</h2>
            <p>Thanks for contacting Mrembo Saloon. We are working on it and we will get in touch with you soon.</p>
            <p>(An email confirmation has been sent to " . htmlspecialchars($email) . ")</p>
            <div class='buttons'>
              <button class='go-back' onclick=\"window.location.href='index.html'\">Go Back to Home Page</button>
              <button class='exit' onclick=\"window.close()\">Exit</button>
            </div>
        </div>
    </body>
    </html>";

} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
