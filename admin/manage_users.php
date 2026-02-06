<?php include '../includes/db.php'; ?>
<?php
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
}
$users = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Manage Users</h1>
        <table class="bg-white rounded shadow w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($user = $users->fetch_assoc()){ ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $user['id']; ?></td>
                        <td class="px-4 py-2"><?php echo $user['name']; ?></td>
                        <td class="px-4 py-2"><?php echo $user['email']; ?></td>
                        <td class="px-4 py-2">
                            <a href="view_user.php?id=<?php echo $user['id']; ?>" class="text-blue-500">View</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
