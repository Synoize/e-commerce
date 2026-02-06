<?php include 'includes/db.php'; ?>
<?php
$sql = "SELECT * FROM products LIMIT 8";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Site</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">E-Commerce</h1>
            <nav>
                <a href="pages/products.php" class="mr-4">Products</a>
                <a href="pages/cart.php" class="mr-4">Cart</a>
                <?php if(isset($_SESSION['user_id'])){ ?>
                    <a href="pages/profile.php" class="mr-4">Profile</a>
                    <a href="logout.php">Logout</a>
                <?php } else { ?>
                    <a href="pages/login.php" class="mr-4">Login</a>
                    <a href="pages/register.php">Register</a>
                <?php } ?>
            </nav>
        </div>
    </header>
    <main class="container mx-auto px-4 py-8">
        <h2 class="text-3xl font-bold mb-8">Featured Products</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <?php while($product = $result->fetch_assoc()){ ?>
                <div class="bg-white p-4 rounded shadow">
                    <img src="assets/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-48 object-cover mb-4">
                    <h3 class="text-xl font-bold"><?php echo $product['name']; ?></h3>
                    <p class="text-gray-600">$<?php echo $product['price']; ?></p>
                    <a href="pages/product_detail.php?id=<?php echo $product['id']; ?>" class="bg-blue-500 text-white px-4 py-2 rounded mt-4 inline-block">View</a>
                </div>
            <?php } ?>
        </div>
    </main>
</body>
</html>
