<?php session_start(); if(!isset($_SESSION['admin'])) die("Unauthorized"); include 'config.php'; ?>
<h1>Admin Panel - Stainless Steel Shop</h1>
<h2>Add New Product</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product Name" required>
    <textarea name="desc" placeholder="Description"></textarea>
    <input type="text" name="price" placeholder="Price (LKR)">
    <input type="file" name="image" accept="image/*" required>
    <button type="submit" name="add_product">Add Product</button>
</form>

<?php
if(isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];
    $target = "uploads/".time()."_".basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
    $stmt = $db->prepare("INSERT INTO products (name, description, price, image) VALUES (:n, :d, :p, :i)");
    $stmt->bindValue(':n', $name);
    $stmt->bindValue(':d', $desc);
    $stmt->bindValue(':p', $price);
    $stmt->bindValue(':i', $target);
    $stmt->execute();
    echo "<p>Product added!</p>";
}

if(isset($_GET['delete'])) {
    $db->exec("DELETE FROM products WHERE id=".$_GET['delete']);
    echo "<p>Deleted</p>";
}

// Fake likes
if(isset($_POST['fake_likes'])) {
    $pid = $_POST['product_id'];
    $likes = intval($_POST['likes']);
    $db->exec("UPDATE products SET likes = likes + $likes WHERE id=$pid");
    echo "<p>Added $likes fake likes</p>";
}

// Fake comment
if(isset($_POST['fake_comment'])) {
    $pid = $_POST['product_id'];
    $comm = $_POST['comment'];
    $db->exec("INSERT INTO comments (product_id, comment, is_fake) VALUES ($pid, '$comm', 1)");
    echo "<p>Fake comment added</p>";
}
?>

<h2>Existing Products</h2>
<?php
$res = $db->query("SELECT * FROM products");
while($row = $res->fetchArray()) {
    echo "<div style='border:1px solid #ccc; margin:10px; padding:10px'>";
    echo "<img src='{$row['image']}' width='100'><br>";
    echo "<b>{$row['name']}</b> - ₹{$row['price']}<br>";
    echo "Likes: {$row['likes']}<br>";
    echo "<form method='post' style='display:inline-block'>";
    echo "<input type='hidden' name='product_id' value='{$row['id']}'>";
    echo "<input type='number' name='likes' placeholder='Add likes'>";
    echo "<button type='submit' name='fake_likes'>➕ Fake Likes</button>";
    echo "</form>";
    echo "<form method='post' style='display:inline-block'>";
    echo "<input type='hidden' name='product_id' value='{$row['id']}'>";
    echo "<input type='text' name='comment' placeholder='Fake comment'>";
    echo "<button type='submit' name='fake_comment'>💬 Fake Comment</button>";
    echo "</form>";
    echo "<a href='?delete={$row['id']}' onclick='return confirm(\"Delete?\");'>❌ Delete</a>";
    echo "</div>";
}
?>
<a href="logout.php">Logout</a>