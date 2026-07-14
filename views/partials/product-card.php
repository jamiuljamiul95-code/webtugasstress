<?php
$product = $product ?? [];
$hasDiscount = $product['discount'] > 0;
$discountPercent = $hasDiscount ? round(($product['discount'] / $product['price']) * 100) : 0;
$finalPrice = $product['price'] - $product['discount'];
?>
<div class="product-card card h-100">
    <div class="position-relative">
        <a href="/products/detail/<?= $product['id'] ?>">
            <img src="<?= $product['thumbnail'] ? '/uploads/products/' . $product['thumbnail'] : '/assets/images/placeholder.jpg' ?>"
                class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
        </a>
        <?php if ($hasDiscount): ?>
        <span class="badge-discount position-absolute top-0 start-0 m-2">-<?= $discountPercent ?>%</span>
        <?php endif; ?>
        <button class="btn-wishlist position-absolute top-0 end-0 m-2" onclick="toggleWishlist(<?= $product['id'] ?>)">
            <i class="bi bi-heart"></i>
        </button>
    </div>
    <div class="card-body">
        <a href="/products/detail/<?= $product['id'] ?>" class="text-decoration-none">
            <h6 class="product-name"><?= htmlspecialchars($product['name']) ?></h6>
        </a>
        <div class="d-flex align-items-center gap-2">
            <span class="product-price"><?= formatPrice($finalPrice) ?></span>
            <?php if ($hasDiscount): ?>
            <span class="product-old-price"><?= formatPrice($product['price']) ?></span>
            <?php endif; ?>
        </div>
        <?php if ($product['stock'] < 5 && $product['stock'] > 0): ?>
        <small class="text-warning">Only <?= $product['stock'] ?> left</small>
        <?php elseif ($product['stock'] == 0): ?>
        <span class="badge bg-danger">Out of Stock</span>
        <?php endif; ?>
    </div>
    <div class="card-footer bg-transparent border-0 pt-0">
        <button class="btn btn-primary w-100 add-to-cart" data-product="<?= $product['id'] ?>">
            <i class="bi bi-cart-plus"></i> Add to Cart
        </button>
    </div>
</div>