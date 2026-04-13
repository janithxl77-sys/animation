<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stainless Steel with Daya Engineering</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div id="bg-animation"></div>
    <div class="content">
        <header>
            <h1>🔩 Stainless Steel with Daya Engineering</h1>
            <p>📍 Nagolla, Dambulla Road | 📞 077-1234567 | 📱 WhatsApp: 077-7654321</p>
        </header>

        <div class="weather-panel">
            <h3>🌤️ වත්මන් කාලගුණය හා උෂ්ණත්වය</h3>
            <div id="weather-info">Loading...</div>
            <label>📍 ස්ථානය තෝරන්න:</label>
            <select id="location">
                <option value="Hettipola">Hettipola</option>
                <option value="Wilgamuwa">Wilgamuwa</option>
                <option value="Mathale">Mathale</option>
                <option value="Sri Lanka">Sri Lanka</option>
            </select>
        </div>

        <h2>🛒 අපගේ නිෂ්පාදන</h2>
        <div id="products" class="product-grid"></div>
    </div>

    <script src="background.js"></script>
    <script>
        function loadProducts() {
            $.get('get_products.php', function(data) {
                $('#products').html(data);
            });
        }

        function likeProduct(id) {
            $.post('like_product.php', {id: id}, function() {
                loadProducts();
            });
        }

        function addComment(productId) {
            let comment = prompt("ඔබේ අදහස ලියන්න:");
            if(comment) {
                $.post('add_comment.php', {product_id: productId, comment: comment}, function() {
                    loadProducts();
                });
            }
        }

        $(document).ready(function() {
            loadProducts();
            $('#location').change(function() {
                let loc = $(this).val();
                $.post('update_location.php', {location: loc}, function() {
                    location.reload();
                });
            });
        });
    </script>
</body>
</html>