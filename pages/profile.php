<?php include '../includes/db.php'; ?>
<?php
$user_id = $_SESSION['user_id'];
if(isset($_POST['add_address'])){
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip = $_POST['zip'];
    $sql = "INSERT INTO addresses (user_id, address, city, state, zip) VALUES ('$user_id', '$address', '$city', '$state', '$zip')";
    $conn->query($sql);
}
$sql = "SELECT * FROM users WHERE id='$user_id'";
$user = $conn->query($sql)->fetch_assoc();
$addresses = $conn->query("SELECT * FROM addresses WHERE user_id='$user_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Profile</h1>
        <div class="bg-white p-8 rounded shadow mb-8">
            <h2 class="text-2xl font-bold mb-4">User Information</h2>
            <p>Name: <?php echo $user['name']; ?></p>
            <p>Email: <?php echo $user['email']; ?></p>
        </div>
        <div class="bg-white p-8 rounded shadow">
            <h2 class="text-2xl font-bold mb-4">Addresses</h2>
            <form method="POST" class="mb-4">
                <div class="mb-4">
                    <label class="block text-gray-700">Address</label>
                    <input type="text" name="address" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">City</label>
                    <input type="text" name="city" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">State</label>
                    <input type="text" name="state" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Zip</label>
                    <input type="text" name="zip" class="w-full px-3 py-2 border rounded" required>
                </div>
                <button type="submit" name="add_address" class="bg-blue-500 text-white px-4 py-2 rounded">Add Address</button>
            </form>
            <ul>
                <?php while($addr = $addresses->fetch_assoc()){ ?>
                    <li><?php echo $addr['address'] . ', ' . $addr['city'] . ', ' . $addr['state'] . ' ' . $addr['zip']; ?></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</body>
</html>
