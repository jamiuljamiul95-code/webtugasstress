<div class="container py-4">
    <h1 class="mb-4">My Wishlist</h1>

    <?php if (!empty($items)): ?>
        <div class="row g-4">
            <?php foreach ($items as $item): ?>
                <div class="col-6 col-md-3">
                    <div class="product-card card h-100" id="wishlist-<?= $item['id'] ?>">
                        <div class="position-relative">
                            <a href="/products/detail/<?= $item['product_id'] ?>">
                                <img src="<?= $item['thumbnail'] ? '/uploads/products/' . $item['thumbnail'] : '/assets/images/placeholder.jpg' ?>"
                                    class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>">
                            </a>
                            <button class="btn-wishlist position-absolute top-0 end-0 m-2 active"
                                onclick="removeWishlist(<?= $item['id'] ?>)">
                                <i class="bi bi-heart-fill text-danger"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <a href="/products/detail/<?= $item['product_id'] ?>" class="text-decoration-none">
                                <h6 class="product-name"><?= htmlspecialchars($item['name']) ?></h6>
                            </a>
                            <div class="d-flex align-items-center gap-2">
                                <span class="product-price"><?= formatPrice($item['price'] - ($item['discount'] ?? 0)) ?></span>
                                <?php if ($item['discount'] > 0): ?>
                                    <span class="product-old-price"><?= formatPrice($item['price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if ($item['rating']): ?>
                                <div class="text-warning small">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $item['rating'] ? '-fill' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0">
                            <button class="btn btn-primary w-100 add-to-cart" data-product="<?= $item['product_id'] ?>">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-heart fs-1 text-muted"></i>
            <h4 class="mt-3 text-muted">Your wishlist is empty</h4>
            <p class="text-muted">Start adding products you love.</p>
            <a href="/products/catalog" class="btn btn-primary">Browse Products</a>
        </div>
    <?php endif; ?>
</div>

<script>
    function removeWishlist(id) {
        Swal.fire({
            title: 'Remove from wishlist?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Remove'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('/wishlist/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: id
                    })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('wishlist-' + id).remove();
                            Swal.fire('Removed!', '', 'success');
                        }
                    });
            }
        });
    }
</script>