<?php
$apiUrl = "https://dummyjson.com/products";
$response = file_get_contents($apiUrl);
$data = json_decode($response, true);
$products = $data['products'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Catalog Dashboard</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body class="bg-light">
    <div class="container my-5">
        <h1 class="mb-4 text-center">Product Catalog Dashboard</h1>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <a href="product.php?id=<?= $product['id'] ?>">
                            <img src="<?= $product['thumbnail'] ?>" class="card-img-top p-3" alt="<?= htmlspecialchars($product['title']) ?>" style="height: 200px; object-fit: contain;">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <a href="product.php?id=<?= $product['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($product['title']) ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted flex-grow-1 small">
                                <?= htmlspecialchars($product['description']) ?>
                            </p>
                            <div class="mt-3">
                                <div class="fw-bold text-primary mb-1">$<?= number_format($product['price'], 2) ?></div>
                                <small class="text-warning">Rating: <?= $product['rating'] ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="bootstrap.js"></script>
</body>
</html>