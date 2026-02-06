<?php include '../includes/db.php'; ?>
<?php
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
}
if(isset($_POST['add_product'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../assets/$image");
    $sql = "INSERT INTO products (name, price, description, category_id, image) VALUES ('$name', '$price', '$description', '$category_id', '$image')";
    $conn->query($sql);
}
$products = $conn->query("SELECT p.*, c.name as category FROM products p JOIN categories c ON p.category_id = c.id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Manage Products</h1>
        <form method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded shadow mb-8">
            <h2 class="text-2xl font-bold mb-4">Add Product</h2>
            <div class="mb-4">
                <label class="block text-gray-700">Name</label>
                <input type="text" name="name" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Price</label>
                <input type="number" step="0.01" name="price" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Description</label>
                <textarea name="description" class="w-full px-3 py-2 border rounded" required></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Category</label>
                <select name="category_id" class="w-full px-3 py-2 border rounded" required>
                    <?php
                    $cat_sql = "SELECT * FROM categories";
                    $cat_result = $conn->query($cat_sql);
                    while($cat = $cat_result->fetch_assoc()){
                        echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Image</label>
                <input type="file" name="image" class="w-full px-3 py-2 border rounded" required>
            </div>
            <button type="submit" name="add_product" class="bg-blue-500 text-white px-4 py-2 rounded">Add Product</button>
        </form>
        <table class="bg-white rounded shadow w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Price</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($product = $products->fetch_assoc()){ ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $product['id']; ?></td>
                        <td class="px-4 py-2"><?php echo $product['name']; ?></td>
                        <td class="px-4 py-2">$<?php echo $product['price']; ?></td>
                        <td class="px-4 py-2"><?php echo $product['category']; ?></td>
                        <td class="px-4 py-2">
                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="text-blue-500">Edit</a>
                            <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="text-red-500 ml-4">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
