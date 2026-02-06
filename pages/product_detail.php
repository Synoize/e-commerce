<?php include '../includes/db.php'; ?>
<?php
$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id='$id'";
$product = $conn->query($sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <img src="../assets/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-full">
            </div>
            <div>
                <h1 class="text-3xl font-bold mb-4"><?php echo $product['name']; ?></h1>
                <p class="text-xl text-gray-600 mb-4">$<?php echo $product['price']; ?></p>
                <p class="mb-4"><?php echo $product['description']; ?></p>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="mb-4">
                        <label class="block text-gray-700">Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" class="px-3 py-2 border rounded">
                    </div>
                    <button type="submit" name="add_to_cart" class="bg-blue-500 text-white px-4 py-2 rounded">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
