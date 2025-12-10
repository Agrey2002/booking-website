<?php
// ---------- DATABASE ----------
$conn = new mysqli("localhost", "root", "", "project");

// ---------- CREATE ----------
if (isset($_POST['create'])) {
    $user = $_POST['user_name'];
    $cat = $_POST['payment_category'];
    $amount = $_POST['amount'];
    $method = $_POST['payment_method'];
    $details = $_POST['payment_details'];

    $conn->query("INSERT INTO user_payments (user_name, payment_category, amount, payment_method, payment_details)
                  VALUES ('$user', '$cat', '$amount', '$method', '$details')");
}

// ---------- DELETE ----------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM user_payments WHERE id=$id");
}

// ---------- UPDATE ----------
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $user = $_POST['user_name'];
    $cat = $_POST['payment_category'];
    $amount = $_POST['amount'];
    $method = $_POST['payment_method'];
    $details = $_POST['payment_details'];

    $conn->query("UPDATE user_payments SET 
        user_name='$user',
        payment_category='$cat',
        amount='$amount',
        payment_method='$method',
        payment_details='$details'
        WHERE id=$id
    ");
}

// ---------- EDIT MODE ----------
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $conn->query("SELECT * FROM user_payments WHERE id=$id")->fetch_assoc();
}

// ---------- FETCH ALL ----------
$result = $conn->query("SELECT * FROM user_payments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin CRUD Panel</title>

<style>
    body {
        font-family: "Segoe UI", Tahoma, sans-serif;
        background: #f3f5f7;
        margin: 0;
        padding: 20px;
    }

    .container {
        max-width: 900px;
        background: #fff;
        margin: auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.12);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 28px;
        color: #333;
        letter-spacing: 1px;
    }

    h3 {
        margin-top: 40px;
        color: #444;
        border-left: 4px solid #3498db;
        padding-left: 10px;
    }

    /* FORM STYLE */
    form label {
        font-weight: 600;
        display: block;
        margin-top: 10px;
        color: #555;
    }
    form input, form textarea {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background: #fafafa;
        font-size: 14px;
    }
    form button {
        margin-top: 15px;
        padding: 12px 20px;
        font-size: 16px;
        background: #3498db;
        border: none;
        border-radius: 6px;
        color: #fff;
        cursor: pointer;
        transition: 0.3s;
    }
    form button:hover {
        background: #217dbb;
    }

    /* TABLE STYLE */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
        border-radius: 12px;
        overflow: hidden;
    }
    table thead {
        background: #3498db;
        color: #fff;
    }
    table th, table td {
        padding: 14px;
        font-size: 14px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }
    table tr:hover {
        background: #f4faff;
    }

    /* ACTION LINKS */
    a.action-btn {
        padding: 6px 12px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        font-size: 13px;
        margin-right: 5px;
    }
    a.edit-btn {
        background: #2ecc71;
    }
    a.edit-btn:hover {
        background: #27ae60;
    }
    a.delete-btn {
        background: #e74c3c;
    }
    a.delete-btn:hover {
        background: #c0392b;
    }
</style>

</head>
<body>

<div class="container">

<h2>Admin Payment Management</h2>

<!-- CREATE / EDIT FORM -->
<h3><?php echo $edit ? "Edit Payment" : "Add New Payment"; ?></h3>

<form method="post">

    <?php if ($edit): ?>
        <input type="hidden" name="id" value="<?= $edit['id'] ?>">
    <?php endif; ?>

    <label>Name:</label>
    <input type="text" name="user_name" value="<?= $edit['user_name'] ?? '' ?>">

    <label>Category:</label>
    <input type="text" name="payment_category" value="<?= $edit['payment_category'] ?? '' ?>">

    <label>Amount:</label>
    <input type="text" name="amount" value="<?= $edit['amount'] ?? '' ?>">

    <label>Payment Method:</label>
    <input type="text" name="payment_method" value="<?= $edit['payment_method'] ?? '' ?>">

    <label>Details:</label>
    <textarea name="payment_details" rows="4"><?= $edit['payment_details'] ?? '' ?></textarea>

    <?php if ($edit): ?>
        <button type="submit" name="update">Update Payment</button>
    <?php else: ?>
        <button type="submit" name="create">Create Payment</button>
    <?php endif; ?>

</form>




<!-- DATA TABLE -->
<h3>Available Payments</h3>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Amount</th>
    <th>Method</th>
    <th>Details</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['user_name'] ?></td>
    <td><?= $row['payment_category'] ?></td>
    <td>$<?= $row['amount'] ?></td>
    <td><?= $row['payment_method'] ?></td>
    <td><?= $row['payment_details'] ?></td>
    <td>
        <a href="?edit=<?= $row['id'] ?>" class="action-btn edit-btn">Edit</a>
        <a href="?delete=<?= $row['id'] ?>" class="action-btn delete-btn"
           onclick="return confirm('Delete this record?');">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>

</body>
</html>
