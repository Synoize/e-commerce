<?php include '../includes/db.php'; ?>
<?php
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <a href="manage_products.php" class="bg-white p-8 rounded shadow text-center">
                <h2 class="text-2xl font-bold">Manage Products</h2>
            </a>
            <a href="manage_categories.php" class="bg-white p-8 rounded shadow text-center">
                <h2 class="text-2xl font-bold">Manage Categories</h2>
            </a>
            <a href="manage_orders.php" class="bg-white p-8 rounded shadow text-center">
                <h2 class="text-2xl font-bold">Manage Orders</h2>
            </a>
            <a href="manage_users.php" class="bg-white p-8 rounded shadow text-center">
                <h2 class="text-2xl font-bold">Manage Users</h2>
            </a>
        </div>
    </div>
</body>
</html>
