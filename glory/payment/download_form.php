<?php
if (!isset($_GET['payment_id'])) {
    die("Invalid request");
}

$conn = new mysqli('localhost', 'root', '', 'project');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$payment_id = intval($_GET['payment_id']);

$result = $conn->query("SELECT * FROM user_payments WHERE id=$payment_id");
$payment = $result->fetch_assoc();

if (!$payment) {
    die("Payment not found");
}

// Generate a random set number
$set_number = rand(100000, 999999);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Payment Details & Thank You</title>
</head>
<body>
<h2>Thank You for Using Glory System</h2>
<p>We have received your payment successfully.</p>
<h3>Payment Details</h3>
<ul>
    <li><strong>Name:</strong> <?php echo htmlspecialchars($payment['user_name']); ?></li>
    <li><strong>Category:</strong> <?php echo htmlspecialchars($payment['payment_category']); ?></li>
    <li><strong>Amount:</strong> $<?php echo htmlspecialchars($payment['amount']); ?></li>
    <li><strong>Payment Method:</strong> <?php echo htmlspecialchars($payment['payment_method']); ?></li>
    <li><strong>Details:</strong> <?php echo nl2br(htmlspecialchars($payment['payment_details'])); ?></li>
</ul>

<h3>Your Generated Set Number</h3>
<p>Your set number is: <strong><?php echo $set_number; ?></strong></p>

<p>Thank you for using the Glory System!</p>

</body>
</html>