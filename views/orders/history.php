<div class="container py-4">
    <h1 class="mb-4">My Orders</h1>

    <?php if (!empty($orders)): ?>
        <div class="row g-3">
            <?php foreach ($orders as $order): ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Invoice: </strong>
                                    <span class="text-primary">#<?= htmlspecialchars($order['invoice_number']) ?></span>
                                    <br>
                                    <small class="text-muted"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></small>
                                </div>
                                <div class="col-md-3">
                                    <span class="fw-semibold"><?= formatPrice($order['grand_total']) ?></span>
                                    <br>
                                    <small><?= $order['item_count'] ?> items</small>
                                </div>
                                <div class="col-md-3">
                                    <?= getStatusBadge($order['order_status']) ?>
                                    <br>
                                    <?= getStatusBadge($order['payment_status']) ?>
                                </div>
                                <div class="col-md-3 text-end">
                                    <a href="/orders/<?= $order['id'] ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <?php if ($order['order_status'] == 'pending' || $order['order_status'] == 'waiting_payment'): ?>
                                        <button class="btn btn-outline-danger btn-sm" onclick="cancelOrder(<?= $order['id'] ?>)">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-box-seam fs-1 text-muted"></i>
            <h4 class="mt-3 text-muted">No orders yet</h4>
            <p class="text-muted">Start shopping to place your first order.</p>
            <a href="/products/catalog" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>

<script>
    function cancelOrder(orderId) {
        Swal.fire({
            title: 'Cancel Order?',
            text: 'Are you sure you want to cancel this order?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('/orders/' + orderId + '/cancel', {
                    method: 'POST'
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Cancelled!', 'Order has been cancelled.', 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
            }
        });
    }
</script>