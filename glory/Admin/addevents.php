<?php
session_start();
include '../db.php'; // Make sure this connects to $conn

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Handle form submission
$message = '';
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $event_date = $_POST['event_date'];
    $venue = $_POST['venue'];
    $description = $_POST['description'];

    if (!empty($name) && !empty($event_date) && !empty($venue)) {
        $stmt = $conn->prepare("INSERT INTO events (name, event_date, venue, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $event_date, $venue, $description);

        if ($stmt->execute()) {
            $message = "Event added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Please fill in all required fields (Name, Date, Venue).";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            background: #fff;
            padding: 40px;
            max-width: 600px;
            margin: auto;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-size: 28px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #555;
        }
        input[type="text"], input[type="date"], textarea {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
            transition: border 0.3s;
        }
        input[type="text"]:focus, input[type="date"]:focus, textarea:focus {
            border-color: #2575fc;
            outline: none;
        }
        input[type="submit"] {
            background: #2575fc;
            color: #fff;
            border: none;
            padding: 14px;
            margin-top: 25px;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 18px;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background: #6a11cb;
        }
        .message {
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Add Event</h2>

    <?php if ($message): ?>
        <p class="message <?php if(stripos($message,'error')!==false) echo 'error'; ?>"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Event Name *</label>
        <input type="text" name="name" required>

        <label>Event Date *</label>
        <input type="date" name="event_date" required>

        <label>Venue *</label>
        <textarea name="venue" rows="2" placeholder="Enter venue details" required></textarea>

        <label>Description</label>
        <textarea name="description" rows="4" placeholder="Enter event description"></textarea>

        <input type="submit" name="submit" value="Add Event">
    </form>
</div>
</body>
</html>
