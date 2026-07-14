<div class="container py-4">
    <h1 class="mb-4">Shopping Cart</h1>

    <?php if (!empty($items)): ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <?php foreach ($items as $item): ?>
                    <div class="cart-item d-flex align-items-center gap-3">
                        <img src="<?= $item['thumbnail'] ? '/uploads/products/' . $item['thumbnail'] : '/assets/images/placeholder.jpg' ?>"
                            class="item-image" alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="flex-grow-1">
                            <h6 class="mb-0"><?= htmlspecialchars($item['name']) ?></h6>
                            <?php if ($item['size'] || $item['color']): ?>
                                <small class="text-muted"><?= $item['size'] ?> / <?= $item['color'] ?></small>
                            <?php endif; ?>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <button class="btn btn-sm btn-outline-secondary"
                                    onclick="updateCart(<?= $item['id'] ?>, -1)">-</button>
                                <span id="qty-<?= $item['id'] ?>"><?= $item['quantity'] ?></span>
                                <button class="btn btn-sm btn-outline-secondary"
                                    onclick="updateCart(<?= $item['id'] ?>, 1)">+</button>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
                            <button class="btn btn-sm btn-danger" onclick="removeFromCart(<?= $item['id'] ?>)">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="col-lg-4">
                <div class="checkout-summary">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <?php
                    $subtotal = 0;
                    foreach ($items as $item) {
                        $subtotal += $item['price'] * $item['quantity'];
                    }
                    ?>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span><?= formatPrice($subtotal) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span>Shipping</span>
                        <span>Calculated at checkout</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span><?= formatPrice($subtotal) ?></span>
                    </div>
                    <a href="/checkout" class="btn btn-primary w-100 mt-3">
                        <i class="bi bi-arrow-right"></i> Proceed to Checkout
                    </a>
                    <a href="/products/catalog" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
            <h4 class="mt-3 text-muted">Your cart is empty</h4>
            <p class="text-muted">Start shopping to add items to your cart.</p>
            <a href="/products/catalog" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>

<script>
    function updateCart(itemId, change) {
        let qtySpan = document.getElementById('qty-' + itemId);
        let newQty = parseInt(qtySpan.textContent) + change;
        if (newQty < 1) return;

        fetch('/cart/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                item_id: itemId,
                quantity: newQty
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
    }

    function removeFromCart(itemId) {
        Swal.fire({
            title: 'Remove item?',
            text: 'Are you sure you want to remove this item?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Remove'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('/cart/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        item_id: itemId
                    })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
            }
        });
    }
</script>