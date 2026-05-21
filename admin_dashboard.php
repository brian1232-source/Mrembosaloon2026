<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Database Connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'mrembo_saloon';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Data
$contacts_result = $conn->query("SELECT * FROM contact");
$contacts_error = $conn->error;

$ratings_result = $conn->query("SELECT * FROM ratings");
$ratings_error = $conn->error;

$users_result = $conn->query("SELECT * FROM users");
$users_error = $conn->error;

$appointments_result = $conn->query("SELECT * FROM appointments ORDER BY appointment_date DESC, appointment_time ASC");
$appointments_error = $conn->error;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Mrembo Saloon</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<nav class="sidebar">
    <h2>Mrembo Saloon</h2>
    <a href="#dashboard" class="active">Dashboard</a>
    <a href="#appointments">Appointments</a>
    <a href="#messages">Messages</a>
    <a href="#ratings">Ratings</a>
    <a href="#users">Users</a>
    <a href="admin_logout.php" class="logout">Logout</a>
</nav>

<div class="main-content">
    <header id="dashboard">
        <h1>Admin Dashboard</h1>
        <p>Welcome back, Admin. Here is an overview of your saloon's activity.</p>
    </header>

    <!-- APPOINTMENTS SECTION -->
    <div class="section" id="appointments">
        <h2>Appointments</h2>
        <?php if ($appointments_error): ?>
            <div class="error-msg">Error loading appointments: <?php echo htmlspecialchars($appointments_error); ?></div>
        <?php endif; ?>
        <?php if ($appointments_result && $appointments_result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Client Name</th>
                        <th>Service</th>
                        <th>Phone</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $appointments_result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($row['appointment_date']); ?></strong><br>
                            <small><?php echo htmlspecialchars($row['appointment_time']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><span class="badge badge-good"><?php echo htmlspecialchars($row['service']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['message']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <?php if (!$appointments_error): ?><p class="empty-msg">No appointments booked yet.</p><?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- CONTACT MESSAGES SECTION -->
    <div class="section" id="messages">
        <h2>Recent Messages</h2>
        <?php if ($contacts_error): ?>
            <div class="error-msg">Error loading messages: <?php echo htmlspecialchars($contacts_error); ?></div>
        <?php endif; ?>
        <?php if ($contacts_result && $contacts_result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        
                        <th>Name</th>
                        <th>Email</th>
                        
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $contacts_result->fetch_assoc()): ?>
                    <tr>
                       
                        <td><strong><?php echo htmlspecialchars($row['name'] ?? $row['Name'] ?? 'No Name'); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['email'] ?? $row['Email'] ?? '-'); ?></td>
                        
                        <td><?php echo nl2br(htmlspecialchars($row['message'] ?? $row['Message'] ?? '-')); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <?php if (!$contacts_error): ?><p class="empty-msg">No messages found.</p><?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- RATINGS SECTION -->
    <div class="section" id="ratings">
        <h2>Customer Ratings</h2>
        <?php if ($ratings_error): ?>
            <div class="error-msg">Error loading ratings: <?php echo htmlspecialchars($ratings_error); ?></div>
        <?php endif; ?>
        <?php if ($ratings_result && $ratings_result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Rating</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $ratings_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id'] ?? $row['ID'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['rating'] ?? $row['Rating'] ?? '0'); ?> / 5</td>
                        <td>
                            <?php 
                                $status = strtoupper($row['status'] ?? $row['Status'] ?? 'UNKNOWN');
                                $class = 'badge-average';
                                if(strpos($status, 'EXCELLENT') !== false) $class = 'badge-excellent';
                                elseif(strpos($status, 'GOOD') !== false) $class = 'badge-good';
                                elseif(strpos($status, 'VERY POOR') !== false) $class = 'badge-very-poor';
                                elseif(strpos($status, 'POOR') !== false) $class = 'badge-poor';
                            ?>
                            <span class="badge <?php echo $class; ?>"><?php echo htmlspecialchars($status); ?></span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <?php if (!$ratings_error): ?><p class="empty-msg">No ratings found.</p><?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- USERS SECTION -->
    <div class="section" id="users">
        <h2>Registered Users</h2>
        <?php if ($users_error): ?>
            <div class="error-msg">Error loading users: <?php echo htmlspecialchars($users_error); ?></div>
        <?php endif; ?>
        <?php if ($users_result && $users_result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                       
                        <th>Username</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $users_result->fetch_assoc()): ?>
                    <tr>
                        
                        <td><strong><?php echo htmlspecialchars($row['username'] ?? $row['Username'] ?? 'Unknown'); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['email'] ?? $row['Email'] ?? '-'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <?php if (!$users_error): ?><p class="empty-msg">No registered users found.</p><?php endif; ?>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
<?php $conn->close(); ?>