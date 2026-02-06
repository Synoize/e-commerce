<?php include '../includes/db.php'; ?>
<?php
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
}
if(isset($_POST['add_category'])){
    $name = $_POST['name'];
    $sql = "INSERT INTO categories (name) VALUES ('$name')";
    $conn->query($sql);
}
$categories = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Manage Categories</h1>
        <form method="POST" class="bg-white p-8 rounded shadow mb-8">
            <h2 class="text-2xl font-bold mb-4">Add Category</h2>
            <div class="mb-4">
                <label class="block text-gray-700">Name</label>
                <input type="text" name="name" class="w-full px-3 py-2 border rounded" required>
            </div>
            <button type="submit" name="add_category" class="bg-blue-500 text-white px-4 py-2 rounded">Add Category</button>
        </form>
        <table class="bg-white rounded shadow w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($category = $categories->fetch_assoc()){ ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $category['id']; ?></td>
                        <td class="px-4 py-2"><?php echo $category['name']; ?></td>
                        <td class="px-4 py-2">
                            <a href="edit_category.php?id=<?php echo $category['id']; ?>" class="text-blue-500">Edit</a>
                            <a href="delete_category.php?id=<?php echo $category['id']; ?>" class="text-red-500 ml-4">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
