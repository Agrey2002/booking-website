<?php
// Connect to database
$conn = new mysqli('localhost', 'root', '', 'project');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch categories for dropdown
$result = $conn->query("SELECT category_name, price FROM payment_categories");
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_name = $_POST['user_name'];
    $category = $_POST['category'];
    $payment_details = $_POST['payment_details'];
    $payment_method = $_POST['payment_method'];

    // Get price for selected category
    $price_result = $conn->query("SELECT price FROM payment_categories WHERE category_name='$category'");
    $price_row = $price_result->fetch_assoc();
    $amount = $price_row['price'];

    // Save payment info
    $stmt = $conn->prepare("INSERT INTO user_payments (user_name, payment_category, amount, payment_method, payment_details) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $user_name, $category, $amount, $payment_method, $payment_details);
    $stmt->execute();
    $payment_id = $stmt->insert_id; // Get inserted payment ID
    $stmt->close();

    // Redirect to download page
    header("Location: download_form.php?payment_id=$payment_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>User Payment Form</title>
<style>
body { font-family: Arial, sans-serif; }
form { max-width: 400px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; }
label { display: block; margin-top: 10px; }
input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; }
button { margin-top: 15px; padding: 10px 15px; }
</style>
</head>
<body>

<h2>Payment Form</h2>
<form method="POST" action="">
    <label for="user_name">Your Name:</label>
    <input type="text" id="user_name" name="user_name" required />

    <label for="category">Select Payment Category:</label>
    <select id="category" name="category" required>
        <option value="">--Select--</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['category_name']; ?>">
                <?php echo $cat['category_name'] . " - $" . $cat['price']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="payment_method">Select Payment Method:</label>
    <select id="payment_method" name="payment_method" required>
        <option value="">--Select--</option>
        <option value="Mobile Money">Mobile Money</option>
        <option value="Credit Card">Credit Card</option>
        <option value="PayPal">PayPal</option>
    </select>

    <label for="payment_details">Payment Details:</label>
    <textarea id="payment_details" name="payment_details" rows="4" placeholder="Enter payment transaction details..." required></textarea>

    <button type="submit">Pay</button>
</form>

</body>
</html>