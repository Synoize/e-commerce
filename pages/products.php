<?php include '../includes/db.php'; ?>
<?php
$category = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM products WHERE 1";
if($category) $sql .= " AND category_id='$category'";
if($search) $sql .= " AND name LIKE '%$search%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Products</h1>
        <form method="GET" class="mb-8">
            <input type="text" name="search" placeholder="Search products" class="px-3 py-2 border rounded mr-4">
            <select name="category" class="px-3 py-2 border rounded mr-4">
                <option value="">All Categories</option>
                <?php
                $cat_sql = "SELECT * FROM categories";
                $cat_result = $conn->query($cat_sql);
                while($cat = $cat_result->fetch_assoc()){
                    echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                }
                ?>
            </select>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
        </form>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php while($product = $result->fetch_assoc()){ ?>
                <div class="bg-white p-4 rounded shadow">
                    <img src="../assets/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-48 object-cover mb-4">
                    <h2 class="text-xl font-bold"><?php echo $product['name']; ?></h2>
                    <p class="text-gray-600">$<?php echo $product['price']; ?></p>
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="bg-blue-500 text-white px-4 py-2 rounded mt-4 inline-block">View Details</a>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
