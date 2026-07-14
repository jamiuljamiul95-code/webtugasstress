<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/products/catalog">Catalog</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Product Images -->
        <div class="col-lg-6">
            <div class="position-relative">
                <img src="<?= $product['thumbnail'] ? '/uploads/products/' . $product['thumbnail'] : '/assets/images/placeholder.jpg' ?>"
                    class="img-fluid rounded-4" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <?php if (!empty($images)): ?>
                <div class="row g-2 mt-3">
                    <?php foreach ($images as $img): ?>
                        <div class="col-3">
                            <img src="/uploads/products/<?= $img['image'] ?>" class="img-fluid rounded-3"
                                style="cursor: pointer;"
                                onclick="this.parentElement.parentElement.previousElementSibling.querySelector('img').src=this.src">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <h1 class="display-6 fw-bold"><?= htmlspecialchars($product['name']) ?></h1>

            <div class="d-flex align-items-center gap-3 mt-2">
                <div class="text-warning">
                    <?php
                    $avgRating = $rating['avg_rating'] ?? 0;
                    for ($i = 1; $i <= 5; $i++):
                        ?>
                        <i class="bi bi-star<?= $i <= $avgRating ? '-fill' : '' ?>"></i>
                    <?php endfor; ?>
                </div>
                <span class="text-muted">(<?= $rating['total'] ?? 0 ?> reviews)</span>
                <span class="badge bg-light text-dark">SKU: <?= $product['sku'] ?></span>
            </div>

            <div class="mt-3">
                <?php if ($product['discount'] > 0): ?>
                    <span
                        class="product-price display-6"><?= formatPrice($product['price'] - $product['discount']) ?></span>
                    <span class="product-old-price ms-2"><?= formatPrice($product['price']) ?></span>
                    <span
                        class="badge-discount ms-2">-<?= round(($product['discount'] / $product['price']) * 100) ?>%</span>
                <?php else: ?>
                    <span class="product-price display-6"><?= formatPrice($product['price']) ?></span>
                <?php endif; ?>
            </div>

            <div class="mt-3">
                <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>

            <!-- Stock -->
            <div class="mt-3">
                <?php if ($product['stock'] > 0): ?>
                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> In Stock</span>
                    <?php if ($product['stock'] < 10): ?>
                        <span class="badge bg-warning text-dark">Only <?= $product['stock'] ?> left</span>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Out of Stock</span>
                <?php endif; ?>
            </div>

            <!-- Variants -->
            <?php if (!empty($variants)): ?>
                <div class="mt-3">
                    <label class="form-label fw-semibold">Size / Color</label>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($variants as $variant): ?>
                            <button class="btn btn-outline-secondary btn-sm variant-btn" data-id="<?= $variant['id'] ?>"
                                data-stock="<?= $variant['stock'] ?>" <?= $variant['stock'] <= 0 ? 'disabled' : '' ?>>
                                <?= $variant['size'] ?> - <?= $variant['color'] ?>
                                <?php if ($variant['additional_price'] > 0): ?>
                                    (+<?= formatPrice($variant['additional_price']) ?>)
                                <?php endif; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Quantity -->
            <div class="mt-3">
                <label class="form-label fw-semibold">Quantity</label>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary" onclick="decreaseQty()">-</button>
                    <input type="number" id="quantity" value="1" min="1" max="<?= $product['stock'] ?>"
                        class="form-control text-center" style="width: 80px;">
                    <button class="btn btn-outline-secondary" onclick="increaseQty()">+</button>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-4 d-flex gap-2">
                <?php if ($product['stock'] > 0): ?>
                    <button class="btn btn-primary btn-lg flex-grow-1 add-to-cart" data-product="<?= $product['id'] ?>">
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                    <button class="btn btn-outline-dark btn-lg wishlist-btn"
                        onclick="toggleWishlist(<?= $product['id'] ?>)">
                        <i class="bi bi-heart"></i>
                    </button>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg flex-grow-1" disabled>Out of Stock</button>
                <?php endif; ?>
            </div>

            <!-- Share -->
            <div class="mt-3">
                <span class="text-muted">Share:</span>
                <a href="#" class="text-decoration-none ms-2"><i class="bi bi-whatsapp text-success"></i></a>
                <a href="#" class="text-decoration-none ms-2"><i class="bi bi-instagram text-danger"></i></a>
                <a href="#" class="text-decoration-none ms-2"><i class="bi bi-twitter text-info"></i></a>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <section class="mt-5">
            <h3 class="fw-bold mb-4">You May Also Like</h3>
            <div class="row g-4">
                <?php foreach ($relatedProducts as $related): ?>
                    <div class="col-6 col-md-3">
                        <?php $this->partial('product-card', ['product' => $related]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Reviews -->
    <section class="mt-5">
        <h3 class="fw-bold mb-4">Customer Reviews</h3>
        <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as $review): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <img src="<?= getAvatarUrl($review) ?>" alt="Avatar" class="rounded-circle" width="48" height="48">
                            <div>
                                <h6 class="mb-0"><?= htmlspecialchars($review['fullname']) ?></h6>
                                <div class="text-warning small">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $review['rating'] ? '-fill' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <p class="mt-2 mb-0"><?= htmlspecialchars($review['review']) ?></p>
                        <small class="text-muted"><?= date('d M Y', strtotime($review['created_at'])) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">No reviews yet. Be the first to review this product!</p>
        <?php endif; ?>
    </section>
</div>

<script>
    function decreaseQty() {
        let qty = document.getElementById('quantity');
        if (qty.value > 1) qty.value = parseInt(qty.value) - 1;
    }

    function increaseQty() {
        let qty = document.getElementById('quantity');
        let max = parseInt(qty.max);
        if (qty.value < max) qty.value = parseInt(qty.value) + 1;
    }
</script>