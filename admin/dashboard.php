<?php
include '../db.php';

$sql = "SELECT * FROM orders";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MenuBot - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Order List</h2>
        <table border="1">
            <tr>
                <th>Order ID</th>
                <th>Food Items</th>
                <th>Table Number</th>
                <th>Status</th>
                <th>Action</th>
                
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['order_id']; ?></td>
                    <td><?php echo $row['food_items']; ?></td>
                    <td><?php echo $row['table_number']; ?></td>
                    <td><?php echo $row['order_status']; ?></td>
                    <td>
                        <form method="POST" action="update_order.php">
                            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                            <select name="order_status">
                                <option value="Pending" <?php if ($row['order_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                <option value="Preparing" <?php if ($row['order_status'] == 'Preparing') echo 'selected'; ?>>Preparing</option>
                                <option value="Served" <?php if ($row['order_status'] == 'Served') echo 'selected'; ?>>Served</option>
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
