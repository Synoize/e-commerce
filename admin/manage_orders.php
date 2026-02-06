<?php include '../includes/db.php'; ?>
<?php
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
}
$orders = $conn->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Manage Orders</h1>
        <table class="bg-white rounded shadow w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">User</th>
                    <th class="px-4 py-2">Total</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $orders->fetch_assoc()){ ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $order['id']; ?></td>
                        <td class="px-4 py-2"><?php echo $order['user_name']; ?></td>
                        <td class="px-4 py-2">$<?php echo $order['total']; ?></td>
                        <td class="px-4 py-2"><?php echo $order['status']; ?></td>
                        <td class="px-4 py-2"><?php echo $order['created_at']; ?></td>
                        <td class="px-4 py-2">
                            <a href="view_order.php?id=<?php echo $order['id']; ?>" class="text-blue-500">View</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
