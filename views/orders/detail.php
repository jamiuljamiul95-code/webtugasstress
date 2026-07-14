<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/orders">My Orders</a></li>
            <li class="breadcrumb-item active">#<?= htmlspecialchars($order['invoice_number']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Order Items -->
            <div class="card p-3">
                <h5 class="fw-bold mb-3">Order Items</h5>
                <?php foreach ($items as $item): ?>
                    <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                        <img src="<?= $item['thumbnail'] ? '/uploads/products/' . $item['thumbnail'] : '/assets/images/placeholder.jpg' ?>"
                            alt="<?= htmlspecialchars($item['name']) ?>"
                            style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        <div class="flex-grow-1">
                            <h6 class="mb-0"><?= htmlspecialchars($item['name']) ?></h6>
                            <?php if ($item['size'] || $item['color']): ?>
                                <small class="text-muted"><?= $item['size'] ?> / <?= $item['color'] ?></small>
                            <?php endif; ?>
                            <div class="d-flex gap-2">
                                <span>Qty: <?= $item['quantity'] ?></span>
                                <span class="text-muted">x <?= formatPrice($item['price']) ?></span>
                            </div>
                        </div>
                        <div class="fw-bold"><?= formatPrice($item['subtotal']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Status Timeline -->
            <div class="card p-3 mt-3">
                <h5 class="fw-bold mb-3">Order Status</h5>
                <div class="order-timeline">
                    <?php
                    $statuses = ['pending', 'waiting_payment', 'paid', 'processing', 'packing', 'shipping', 'delivered', 'completed'];
                    $currentStatus = $order['order_status'];
                    $currentIndex = array_search($currentStatus, $statuses);
                    ?>
                    <div class="d-flex justify-content-between">
                        <?php foreach (['pending', 'processing', 'shipping', 'completed'] as $step): ?>
                            <?php $stepIndex = array_search($step, $statuses); ?>
                            <div class="text-center <?= $stepIndex <= $currentIndex ? 'text-primary' : 'text-muted' ?>">
                                <div class="status-circle <?= $stepIndex <= $currentIndex ? 'active' : '' ?>">
                                    <?php if ($stepIndex < $currentIndex): ?>
                                        <i class="bi bi-check-lg"></i>
                                    <?php elseif ($stepIndex == $currentIndex): ?>
                                        <i class="bi bi-arrow-right"></i>
                                    <?php else: ?>
                                        <?= $stepIndex + 1 ?>
                                    <?php endif; ?>
                                </div>
                                <div class="small mt-1"><?= ucfirst(str_replace('_', ' ', $step)) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Order Summary -->
            <div class="card p-3">
                <h5 class="fw-bold mb-3">Order Summary</h5>
                <div class="d-flex justify-content-between">
                    <span>Invoice</span>
                    <span class="fw-semibold">#<?= htmlspecialchars($order['invoice_number']) ?></span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <span>Date</span>
                    <span><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>Subtotal</span>
                    <span><?= formatPrice($order['subtotal']) ?></span>
                </div>
                <?php if ($order['discount'] > 0): ?>
                    <div class="d-flex justify-content-between text-success">
                        <span>Discount</span>
                        <span>-<?= formatPrice($order['discount']) ?></span>
                    </div>
                <?php endif; ?>
                <div class="d-flex justify-content-between">
                    <span>Shipping</span>
                    <span><?= formatPrice($order['shipping_cost']) ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Grand Total</span>
                    <span><?= formatPrice($order['grand_total']) ?></span>
                </div>
            </div>

            <!-- Payment Info -->
            <?php if ($payment): ?>
                <div class="card p-3 mt-3">
                    <h5 class="fw-bold mb-3">Payment</h5>
                    <div class="d-flex justify-content-between">
                        <span>Method</span>
                        <span class="text-capitalize"><?= $payment['payment_method'] ?></span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span>Status</span>
                        <?= getStatusBadge($payment['status']) ?>
                    </div>
                    <?php if ($payment['proof_image']): ?>
                        <div class="mt-2">
                            <a href="/uploads/payments/<?= $payment['proof_image'] ?>" target="_blank"
                                class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-image"></i> View Proof
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Shipment Info -->
            <?php if ($shipment): ?>
                <div class="card p-3 mt-3">
                    <h5 class="fw-bold mb-3">Shipment</h5>
                    <div class="d-flex justify-content-between">
                        <span>Courier</span>
                        <span class="text-uppercase"><?= htmlspecialchars($shipment['courier']) ?></span>
                    </div>
                    <?php if ($shipment['tracking_number']): ?>
                        <div class="d-flex justify-content-between mt-2">
                            <span>Tracking</span>
                            <span><?= htmlspecialchars($shipment['tracking_number']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mt-2">
                        <span>Status</span>
                        <?= getStatusBadge($shipment['status']) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .status-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .status-circle.active {
        border-color: #C89B52;
        background: #C89B52;
        color: white;
    }

    .status-circle .bi-check-lg {
        font-size: 20px;
    }
</style>