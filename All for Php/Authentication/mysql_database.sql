-- CREATE DATABASE user_login_logout_system;

-- USE user_login_logout_system;

-- CREATE TABLE users (
--     id INT(11) AUTO_INCREMENT PRIMARY KEY,
--     username VARCHAR(50) NOT NULL UNIQUE,
--     email VARCHAR(100) NOT NULL UNIQUE,
--     password VARCHAR(255) NOT NULL,
--     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
-- );
database:
 Database: conference_room_booking

CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_name VARCHAR(100) NOT NULL,
    capacity INT NOT NULL,
    is_active BOOLEAN DEFAULT true
);

CREATE TABLE bookings (
    booking_id VARCHAR(20) PRIMARY KEY,
    room_id INT,
    requester_name VARCHAR(100) NOT NULL,
    requester_email VARCHAR(100) NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    purpose TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert predefined rooms
INSERT INTO rooms (room_name, capacity) VALUES 
('Conference Room A', 10),
('Conference Room B', 20),
('Board Room', 15),
('Meeting Room 1', 6),
('Executive Suite', 8);

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$YourHashedPasswordHere');
config.php:
[11:31 AM, 2/17/2026] Maimuna Apu: conference-booking/
├── index.php
├── check-status.php
├── admin-login.php
├── admin-dashboard.php
├── config.php
├── style.css
└── logout.php
[11:32 AM, 2/17/2026] Maimuna Apu: <?php
session_start();

$host = 'localhost';
$dbname = 'conference_room_booking';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function generateBookingId() {
    return 'BOOK' . date('Ymd') . rand(1000, 9999);
}
?>
config.php:
<?php
require_once 'config.php';

$message = '';
$booking_id = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $booking_id = generateBookingId();
        
        $sql = "INSERT INTO bookings (booking_id, room_id, requester_name, requester_email, 
                booking_date, start_time, end_time, purpose) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $booking_id,
            $_POST['room_id'],
            $_POST['name'],
            $_POST['email'],
            $_POST['booking_date'],
            $_POST['start_time'],
            $_POST['end_time'],
            $_POST['purpose']
        ]);
        
        $message = '<div class="alert alert-success">Booking successful! Your Booking ID: <strong>' . $booking_id . '</strong></div>';
    } catch(Exception $e) {
        $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
    }
}

// Get available rooms
$rooms = $pdo->query("SELECT * FROM rooms WHERE is_active = 1")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conference Room Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">📅 Conference Room Booking</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="check-status.php">Check Status</a>
                <a class="nav-link" href="admin-login.php">Admin Login</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Book a Conference Room</h4>
                    </div>
                    <div class="card-body">
                        <?php echo $message; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="room_id" class="form-label">Select Room *</label>
                                <select class="form-select" id="room_id" name="room_id" required>
                                    <option value="">Choose a room...</option>
                                    <?php foreach($rooms as $room): ?>
                                    <option value="<?php echo $room['id']; ?>">
                                        <?php echo $room['room_name']; ?> (Capacity: <?php echo $room['capacity']; ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="booking_date" class="form-label">Booking Date *</label>
                                <input type="date" class="form-control" id="booking_date" name="booking_date" 
                                       min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_time" class="form-label">Start Time *</label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="end_time" class="form-label">End Time *</label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="purpose" class="form-label">Purpose of Meeting</label>
                                <textarea class="form-control" id="purpose" name="purpose" rows="3"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Submit Booking Request</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

index.php
[11:32 AM, 2/17/2026] Maimuna Apu: <?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $admin = $stmt->fetch();
    
    // For demo purposes - in production use password_verify()
    if ($admin && $_POST['password'] == 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin-dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Admin Login</h4>
                    </div>
                    <div class="card-body">
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
[11:32 AM, 2/17/2026] Maimuna Apu: <?php
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit();
}

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $status = $_POST['action'] == 'approve' ? 'approved' : 'rejected';
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    $stmt->execute([$status, $_POST['booking_id']]);
    
    header('Location: admin-dashboard.php');
    exit();
}

// Get all bookings with room details
$bookings = $pdo->query("SELECT b.*, r.room_name FROM bookings b 
                         JOIN rooms r ON b.room_id = r.id 
                        …
[11:32 AM, 2/17/2026] Maimuna Apu: <?php
session_start();
session_destroy();
header('Location: index.php');
exit();
?>
[11:33 AM, 2/17/2026] Maimuna Apu: body {
    background-color: #f8f9fa;
    min-height: 100vh;
}

.navbar {
    box-shadow: 0 2px 4px rgba(0,0,0,.1);
}

.card {
    border: none;
    border-radius: 10px;
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}

.table th {
    background-color: #f8f9fa;
}

.btn-primary {
    background-color: #0d6efd;
    border: none;
    padding: 10px 20px;
}

.btn-primary:hover {
    background-color: #0b5ed7;
}

.badge {
    padding: 8px 12px;
    font-size: 0.9em;
}

.form-control:focus, .form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

chesck_status.php
[11:32 AM, 2/17/2026] Maimuna Apu: <?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $admin = $stmt->fetch();
    
    // For demo purposes - in production use password_verify()
    if ($admin && $_POST['password'] == 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin-dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Admin Login</h4>
                    </div>
                    <div class="card-body">
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
[11:32 AM, 2/17/2026] Maimuna Apu: <?php
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit();
}

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $status = $_POST['action'] == 'approve' ? 'approved' : 'rejected';
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    $stmt->execute([$status, $_POST['booking_id']]);
    
    header('Location: admin-dashboard.php');
    exit();
}

// Get all bookings with room details
$bookings = $pdo->query("SELECT b.*, r.room_name FROM bookings b 
                         JOIN rooms r ON b.room_id = r.id 
                        …
[11:32 AM, 2/17/2026] Maimuna Apu: <?php
session_start();
session_destroy();
header('Location: index.php');
exit();
?>
[11:33 AM, 2/17/2026] Maimuna Apu: body {
    background-color: #f8f9fa;
    min-height: 100vh;
}

.navbar {
    box-shadow: 0 2px 4px rgba(0,0,0,.1);
}

.card {
    border: none;
    border-radius: 10px;
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}

.table th {
    background-color: #f8f9fa;
}

.btn-primary {
    background-color: #0d6efd;
    border: none;
    padding: 10px 20px;
}

.btn-primary:hover {
    background-color: #0b5ed7;
}

.badge {
    padding: 8px 12px;
    font-size: 0.9em;
}

.form-control:focus, .form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}[11:33 AM, 2/17/2026] Maimuna Apu: CREATE DATABASE conference_room_booking;
USE conference_room_booking;
[11:33 AM, 2/17/2026] Maimuna Apu: -- For testing, insert admin with plain password
INSERT INTO admins (username, password) VALUES ('admin', 'admin123');