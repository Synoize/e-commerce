<?php include '../includes/db.php'; ?>
<?php
$user_id = $_SESSION['user_id'];
if(isset($_POST['add_to_cart'])){
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity') ON DUPLICATE KEY UPDATE quantity = quantity + '$quantity'";
    $conn->query($sql);
}
if(isset($_POST['update_cart'])){
    foreach($_POST['quantity'] as $product_id => $quantity){
        if($quantity > 0){
            $conn->query("UPDATE cart SET quantity='$quantity' WHERE user_id='$user_id' AND product_id='$product_id'");
        } else {
            $conn->query("DELETE FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
        }
    }
}
$sql = "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id='$user_id'";
$result = $conn->query($sql);
$total = 0;
while($item = $result->fetch_assoc()){
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>
        <form method="POST">
            <table class="bg-white rounded shadow w-full mb-8">
                <thead>
                    <tr>
                        <th class="px-4 py-2">Product</th>
                        <th class="px-4 py-2">Price</th>
                        <th class="px-4 py-2">Quantity</th>
                        <th class="px-4 py-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $result->data_seek(0); while($item = $result->fetch_assoc()){ ?>
                        <tr>
                            <td class="px-4 py-2"><?php echo $item['name']; ?></td>
                            <td class="px-4 py-2">$<?php echo $item['price']; ?></td>
                            <td class="px-4 py-2">
                                <input type="number" name="quantity[<?php echo $item['product_id']; ?>]" value="<?php echo $item['quantity']; ?>" min="0" class="w-16 px-2 py-1 border rounded">
                            </td>
                            <td class="px-4 py-2">$<?php echo $item['price'] * $item['quantity']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <button type="submit" name="update_cart" class="bg-blue-500 text-white px-4 py-2 rounded mr-4">Update Cart</button>
            <a href="checkout.php" class="bg-green-500 text-white px-4 py-2 rounded">Checkout</a>
        </form>
        <p class="text-xl">Total: $<?php echo $total; ?></p>
    </div>
</body>
</html>
