<?php
include 'config.php';
$res = $db->query("SELECT * FROM products ORDER BY id DESC");
while($row = $res->fetchArray()) {
    echo "<div class='product-card'>";
    echo "<img src='{$row['image']}' alt='{$row['name']}'>";
    echo "<h3>{$row['name']}</h3>";
    echo "<p>{$row['description']}</p>";
    echo "<p><strong>රු {$row['price']}</strong></p>";
    echo "<p>❤️ {$row['likes']} Likes</p>";
    echo "<button onclick='likeProduct({$row['id']})'>👍 Like</button>";
    echo "<button onclick='addComment({$row['id']})'>💬 Comment</button>";
    
    // Show comments
    $cid = $row['id'];
    $comm = $db->query("SELECT comment FROM comments WHERE product_id=$cid ORDER BY id DESC LIMIT 3");
    echo "<div class='comments'><small>";
    while($c = $comm->fetchArray()) {
        echo "🗣️ {$c['comment']}<br>";
    }
    echo "</small></div>";
    echo "</div>";
}
?>