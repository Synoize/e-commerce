<?php include '../includes/db.php'; ?>
<?php
$user_id = $_SESSION['user_id'];
$sql = "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id='$user_id'";
$result = $conn->query($sql);
$total = 0;
while($item = $result->fetch_assoc()){
    $total += $item['price'] * $item['quantity'];
}
$addresses = $conn->query("SELECT * FROM addresses WHERE user_id='$user_id'");
if(isset($_POST['place_order'])){
    $address_id = $_POST['address_id'];
    $order_sql = "INSERT INTO orders (user_id, address_id, total) VALUES ('$user_id', '$address_id', '$total')";
    $conn->query($order_sql);
    $order_id = $conn->insert_id;
    $result->data_seek(0);
    while($item = $result->fetch_assoc()){
        $order_item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '{$item['product_id']}', '{$item['quantity']}', '{$item['price']}')";
        $conn->query($order_item_sql);
    }
    $conn->query("DELETE FROM cart WHERE user_id='$user_id'");
    header("Location: order_success.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Checkout</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded shadow">
                <h2 class="text-2xl font-bold mb-4">Order Summary</h2>
                <p class="text-xl">Total: $<?php echo $total; ?></p>
            </div>
            <div class="bg-white p-8 rounded shadow">
                <h2 class="text-2xl font-bold mb-4">Select Address</h2>
                <form method="POST">
                    <select name="address_id" class="w-full px-3 py-2 border rounded mb-4" required>
                        <?php while($addr = $addresses->fetch_assoc()){ ?>
                            <option value="<?php echo $addr['id']; ?>"><?php echo $addr['address'] . ', ' . $addr['city']; ?></option>
                        <?php } ?>
                    </select>
                    <button type="submit" name="place_order" class="bg-green-500 text-white px-4 py-2 rounded w-full">Place Order</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
