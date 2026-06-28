<?php
$id = $_GET['id'] ?? 1;
$apiUrl = "https://dummyjson.com/products/" . intval($id);
$response = @file_get_contents($apiUrl);
$product = $response ? json_decode($response, true) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['title'] ?? 'Product Details') ?></title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 800px;">
        <a href="index.php" class="btn btn-outline-secondary mb-4">&larr; Back to Products</a>
        
        <?php if ($product && isset($product['id'])): ?>
            <div class="card p-4 shadow-sm">
                <div class="text-center mb-4">
                    <img src="<?= $product['thumbnail'] ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="img-fluid" style="max-height: 300px; object-fit: contain;">
                </div>
                <div class="card-body p-0">
                    <h1 class="card-title mb-3 fw-bold"><?= htmlspecialchars($product['title']) ?></h1>
                    <p class="card-text text-secondary mb-4 fs-5"><?= htmlspecialchars($product['description']) ?></p>
                    
                    <ul class="list-group list-group-flush border-top">
                        <li class="list-group-item px-0 py-2 border-0"><strong>Price:</strong> $<?= number_format($product['price'], 2) ?></li>
                        <li class="list-group-item px-0 py-2 border-0"><strong>Discount:</strong> <?= $product['discountPercentage'] ?>%</li>
                        <li class="list-group-item px-0 py-2 border-0"><strong>Rating:</strong> <?= $product['rating'] ?>/5</li>
                        <li class="list-group-item px-0 py-2 border-0"><strong>Stock:</strong> <?= $product['stock'] ?></li>
                        <li class="list-group-item px-0 py-2 border-0"><strong>Brand:</strong> <?= htmlspecialchars($product['brand'] ?? 'N/A') ?></li>
                        <li class="list-group-item px-0 py-2 border-0"><strong>Category:</strong> <?= htmlspecialchars($product['category']) ?></li>
                    </ul>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">Product not found.</div>
        <?php endif; ?>
    </div>
    <script src="bootstrap.js"></script>
</body>
</html>